const API = '/api';
const tokenKey = 'cv_equipo_token';
const resourceInfo = {
  cursos: { title: 'Cursos', fields: [['title', 'Nombre del curso', 'text', true], ['institution', 'Institución', 'text'], ['completed_at', 'Fecha de finalización', 'date']] },
  habilidades: { title: 'Habilidades', fields: [['name', 'Habilidad', 'text', true], ['level', 'Nivel', 'text']] },
  experiencias: { title: 'Experiencias', fields: [['position', 'Cargo', 'text', true], ['company', 'Empresa', 'text', true], ['description', 'Descripción', 'textarea'], ['starts_on', 'Desde', 'date'], ['ends_on', 'Hasta', 'date']] },
  proyectos: { title: 'Proyectos', fields: [['title', 'Nombre del proyecto', 'text', true], ['description', 'Descripción', 'textarea'], ['url', 'Enlace', 'url'], ['technologies', 'Tecnologías', 'text']] },
};
let activeProfile = null;
let currentUser = null;
let editingId = null;

const $ = (selector) => document.querySelector(selector);
const esc = (value = '') => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
const initials = (name = 'CV') => name.split(/\s+/).slice(0, 2).map((part) => part[0] || '').join('').toUpperCase();
const toast = (message) => { const node = $('#toast'); node.textContent = message; node.classList.add('visible'); setTimeout(() => node.classList.remove('visible'), 2800); };

async function api(path, options = {}) {
  const headers = { Accept: 'application/json', ...(options.headers || {}) };
  const token = localStorage.getItem(tokenKey);
  if (token) headers.Authorization = `Bearer ${token}`;
  if (options.body && !(options.body instanceof FormData)) headers['Content-Type'] = 'application/json';
  const response = await fetch(`${API}${path}`, { ...options, headers });
  const data = response.status === 204 ? null : await response.json().catch(() => ({}));
  if (!response.ok) {
    if (response.status === 401 && token) clearSession(false);
    const message = data?.message || data?.errors && Object.values(data.errors).flat().join(' ') || 'No se pudo completar la solicitud.';
    throw new Error(message);
  }
  return data;
}

function avatar(profile, className = 'avatar') {
  return profile.photo_url
    ? `<img class="${className}" src="${esc(profile.photo_url)}" alt="Fotografía de ${esc(profile.full_name)}" loading="lazy">`
    : `<div class="${className}" aria-hidden="true">${esc(initials(profile.full_name))}</div>`;
}

async function loadProfiles() {
  const profiles = await api('/perfiles');
  $('#profiles').innerHTML = profiles.length ? profiles.map((profile) => `
    <article class="profile-card">
      ${avatar(profile)}
      <h3>${esc(profile.full_name)}</h3>
      <p>${esc(profile.headline || 'Perfil profesional')}</p>
      <a class="profile-link" href="#perfil-${profile.id}" data-profile="${profile.id}">Ver currículum <span aria-hidden="true">↗</span></a>
    </article>`).join('') : '<p class="muted">Aún no hay perfiles cargados.</p>';
  document.querySelectorAll('[data-profile]').forEach((link) => link.addEventListener('click', (event) => {
    event.preventDefault(); history.replaceState(null, '', `#perfil-${link.dataset.profile}`); showProfile(link.dataset.profile);
  }));
}

function sectionList(title, items, label, detail, emptyMessage = 'Sin información registrada.') {
  const content = items?.length
    ? `<ul>${items.map((item) => `<li><strong>${esc(label(item))}</strong>${detail(item) ? ` — ${esc(detail(item))}` : ''}</li>`).join('')}</ul>`
    : `<p class="muted">${esc(emptyMessage)}</p>`;
  return `<article class="detail-block"><h3>${esc(title)}</h3>${content}</article>`;
}

async function showProfile(id) {
  try {
    const profile = await api(`/perfiles/${id}`);
    activeProfile = profile;
    const detail = $('#profile-detail');
    detail.classList.remove('hidden');
    detail.innerHTML = `
      <div class="detail-hero">${avatar(profile)}<div><span class="eyebrow">PERFIL PROFESIONAL</span><h2>${esc(profile.full_name)}</h2><p>${esc(profile.headline || '')}</p></div></div>
      <div class="detail-grid">
        ${sectionList('Presentación', profile.bio ? [profile.bio] : [], (value) => value, () => '')}
        ${sectionList('Formación académica', profile.education ? [profile.education] : [], (value) => value, () => '')}
        ${sectionList('Cursos aprobados', profile.courses, (item) => item.title, (item) => [item.institution, item.completed_at].filter(Boolean).join(' · '))}
        ${sectionList('Habilidades técnicas', profile.skills, (item) => item.name, (item) => item.level)}
        ${sectionList('Experiencia laboral', profile.experiences, (item) => item.position, (item) => [item.company, item.starts_on, item.ends_on].filter(Boolean).join(' · '), 'Sin experiencia laboral registrada.')}
        ${sectionList('Proyectos', profile.projects, (item) => item.title, (item) => item.technologies || item.description, 'Sin proyectos registrados.')}
      </div>
      ${currentUser?.profile?.id === profile.id ? '<div class="form-actions" style="margin-top:22px"><button id="open-admin" class="button button-primary">Editar mi currículum</button></div>' : ''}`;
    $('#open-admin')?.addEventListener('click', openAdmin);
    detail.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } catch (error) { toast(error.message); }
}

function openAdmin() {
  if (!activeProfile || currentUser?.profile?.id !== activeProfile.id) return;
  const admin = $('#admin');
  admin.classList.remove('hidden');
  const form = $('#profile-form');
  for (const key of ['full_name', 'headline', 'photo_url', 'bio', 'education']) form.elements[key].value = activeProfile[key] || '';
  $('#resource-type').value = 'cursos';
  renderItemFields('cursos');
  loadItems('cursos');
  admin.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function renderItemFields(type, values = {}) {
  const info = resourceInfo[type];
  $('#item-fields').innerHTML = info.fields.map(([name, label, inputType, required]) => {
    const control = inputType === 'textarea'
      ? `<textarea name="${name}" rows="3" ${required ? 'required' : ''}>${esc(values[name])}</textarea>`
      : `<input name="${name}" type="${inputType}" value="${esc(values[name] || '')}" ${required ? 'required' : ''}>`;
    return `<label class="${inputType === 'textarea' ? 'span-two' : ''}">${esc(label)}${control}</label>`;
  }).join('');
}

async function loadItems(type) {
  try {
    const items = await api(`/${type}`);
    $('#item-list').innerHTML = items.length ? items.map((item) => {
      const info = resourceInfo[type];
      const titleField = info.fields[0][0];
      const subField = info.fields[1]?.[0];
      return `<div class="item-row"><div><strong>${esc(item[titleField])}</strong><p>${esc(item[subField] || '')}</p></div><div class="item-actions"><button class="small-button" data-edit="${item.id}">Editar</button><button class="small-button danger" data-delete="${item.id}">Eliminar</button></div></div>`;
    }).join('') : '<p class="muted">Aún no hay registros en esta sección.</p>';
    $('#item-list').querySelectorAll('[data-edit]').forEach((button) => button.addEventListener('click', () => editItem(type, items.find((item) => item.id === Number(button.dataset.edit)))));
    $('#item-list').querySelectorAll('[data-delete]').forEach((button) => button.addEventListener('click', () => deleteItem(type, button.dataset.delete)));
  } catch (error) { toast(error.message); }
}

function editItem(type, item) {
  editingId = item.id;
  $('#item-form-title').textContent = `Editar ${resourceInfo[type].title.toLowerCase()}`;
  renderItemFields(type, item);
  $('#cancel-edit').classList.remove('hidden');
  $('#item-form').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function resetItemForm() {
  editingId = null;
  $('#item-form').reset();
  $('#item-form-title').textContent = 'Agregar registro';
  $('#cancel-edit').classList.add('hidden');
}

async function deleteItem(type, id) {
  if (!window.confirm('¿Eliminar este registro?')) return;
  try { await api(`/${type}/${id}`, { method: 'DELETE' }); await loadItems(type); toast('Registro eliminado.'); }
  catch (error) { toast(error.message); }
}

function clearSession(showToast = true) {
  localStorage.removeItem(tokenKey);
  currentUser = null;
  $('#logout').classList.add('hidden');
  $('#login-open').classList.remove('hidden');
  $('#admin').classList.add('hidden');
  if (showToast) toast('Sesión cerrada.');
}

$('#login-open').addEventListener('click', () => $('#login-dialog').showModal());
$('#login-close').addEventListener('click', () => $('#login-dialog').close());
$('#login-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = new FormData(event.currentTarget);
  $('#login-error').textContent = '';
  try {
    const result = await api('/login', { method: 'POST', body: JSON.stringify({ email: form.get('email'), password: form.get('password') }) });
    localStorage.setItem(tokenKey, result.access_token);
    currentUser = result.user;
    $('#login-dialog').close(); event.currentTarget.reset();
    $('#login-open').classList.add('hidden'); $('#logout').classList.remove('hidden');
    await loadProfiles();
    if (currentUser.profile) await showProfile(currentUser.profile.id);
    toast('Sesión iniciada.');
  } catch (error) { $('#login-error').textContent = error.message; }
});

$('#logout').addEventListener('click', async () => {
  try { if (localStorage.getItem(tokenKey)) await api('/logout', { method: 'POST' }); }
  catch (_) { /* La sesión local se elimina aunque el servidor ya no acepte el token. */ }
  clearSession();
});

$('#profile-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const data = Object.fromEntries(new FormData(event.currentTarget));
  try {
    activeProfile = await api('/perfil', { method: 'PUT', body: JSON.stringify(data) });
    currentUser.profile = activeProfile;
    await loadProfiles(); await showProfile(activeProfile.id); toast('Perfil actualizado.');
  } catch (error) { toast(error.message); }
});

$('#resource-type').addEventListener('change', (event) => { resetItemForm(); renderItemFields(event.target.value); loadItems(event.target.value); });
$('#cancel-edit').addEventListener('click', resetItemForm);
$('#item-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const type = $('#resource-type').value;
  const data = Object.fromEntries(new FormData(event.currentTarget));
  const path = `/${type}${editingId ? `/${editingId}` : ''}`;
  try {
    await api(path, { method: editingId ? 'PUT' : 'POST', body: JSON.stringify(data) });
    resetItemForm(); await loadItems(type); await showProfile(activeProfile.id); toast('Registro guardado.');
  } catch (error) { toast(error.message); }
});

async function start() {
  await loadProfiles();
  const token = localStorage.getItem(tokenKey);
  if (token) {
    try {
      currentUser = await api('/me');
      $('#login-open').classList.add('hidden'); $('#logout').classList.remove('hidden');
      if (currentUser.profile) await showProfile(currentUser.profile.id);
    } catch (_) { clearSession(false); }
  }
  const id = location.hash.match(/^#perfil-(\d+)$/)?.[1];
  if (id) await showProfile(id);
}

start().catch((error) => { $('#profiles').innerHTML = `<p class="muted">No se pudieron cargar los perfiles: ${esc(error.message)}</p>`; });
