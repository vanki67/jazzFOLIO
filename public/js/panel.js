const buscar = id => document.getElementById(id);
const login = buscar('login');
const panel = buscar('panel');
const editor = buscar('editor');
const clave = 'portfolio.jwt';
let perfil, seccion, editando, version = 0;
let temporizador;

function mostrarClave(visible) {
  buscar('password').type = visible ? 'text' : 'password';
  buscar('mostrar').setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
  buscar('mostrar').querySelector('use').setAttribute('href', '/img/iconos.svg#' + (visible ? 'ocultar' : 'ojo'));
}
buscar('mostrar').onclick = () => mostrarClave(buscar('password').type === 'password');

// Cada fila define el campo, su etiqueta y el tipo de control HTML.
const formularios = {
  perfiles: ['Mi perfil', [
    ['nombre','Nombre completo','text',true], ['foto','Foto (ruta local o enlace HTTPS)','text'],
    ['descripcion','Presentación','textarea',true], ['formacion','Formación académica','textarea',true]
  ]],
  cursos: ['Cursos', [
    ['nombre','Curso','text',true], ['institucion','Institución'], ['fecha','Fecha de aprobación','date']
  ]],
  habilidades: ['Habilidades', [['nombre','Habilidad','text',true], ['nivel','Nivel']]],
  experiencias: ['Experiencias', [
    ['cargo','Cargo','text',true], ['organizacion','Organización','text',true],
    ['inicio','Desde','date'], ['fin','Hasta','date'], ['descripcion','Descripción','textarea']
  ]],
  proyectos: ['Proyectos', [
    ['nombre','Proyecto','text',true], ['descripcion','Descripción','textarea',true], ['enlace','Enlace','url']
  ]]
};

function avisar(mensaje, error = false) {
  clearTimeout(temporizador);
  buscar('aviso').textContent = mensaje;
  buscar('aviso').className = error ? 'error' : '';
  if (mensaje) temporizador = setTimeout(() => avisar(''), error ? 8000 : 3500);
}

function volverAlLogin() {
  version++;
  localStorage.removeItem(clave);
  perfil = null;
  panel.hidden = true;
  mostrarClave(false);
  login.reset();
  login.hidden = false;
  buscar('registros').replaceChildren();
  buscar('campos').replaceChildren();
}

async function api(ruta, metodo = 'GET', datos) {
  const headers = {Accept:'application/json'};
  if (datos) headers['Content-Type'] = 'application/json';
  const token = localStorage.getItem(clave);
  if (token && ruta !== 'login') headers.Authorization = 'Bearer ' + token;
  const respuesta = await fetch('/api/' + ruta, {
    method:metodo, headers, body:datos ? JSON.stringify(datos) : undefined
  });
  if (respuesta.status === 204) return null;
  if (respuesta.status === 401 && ruta !== 'login') volverAlLogin();
  const cuerpo = await respuesta.json();
  if (!respuesta.ok) {
    const campo = Object.keys(cuerpo.errors || {})[0];
    throw new Error(campo ? 'Revisa el campo «' + campo + '» y vuelve a guardar.' :
      cuerpo.message || 'No se pudo completar la operación.');
  }
  return cuerpo;
}

// Bloquea los botones durante la petición para evitar guardar dos veces.
async function ejecutar(tarea) {
  avisar('');
  document.querySelectorAll('button').forEach(b => b.disabled = true);
  try { await tarea(); }
  catch (e) { avisar(e.message, true); }
  finally { document.querySelectorAll('button').forEach(b => b.disabled = false); }
}

function boton(texto, accion) {
  const b = document.createElement('button');
  b.type = 'button';
  b.textContent = texto;
  b.onclick = accion;
  return b;
}

function abrirEditor(registro = {}) {
  editando = registro.id;
  const tipos = {cursos:'curso', habilidades:'habilidad', experiencias:'experiencia', proyectos:'proyecto'};
  buscar('accion').textContent = seccion === 'perfiles' ? 'Datos personales' :
    (editando ? 'Editar ' : 'Agregar ') + tipos[seccion];
  buscar('cancelar').hidden = !editando || seccion === 'perfiles';
  buscar('campos').replaceChildren();
  for (const [nombre, etiqueta, tipo = 'text', obligatorio] of formularios[seccion][1]) {
    const label = document.createElement('label');
    label.textContent = etiqueta + (obligatorio ? ' *' : '');
    const control = document.createElement(tipo === 'textarea' ? 'textarea' : 'input');
    if (tipo !== 'textarea') control.type = tipo;
    control.required = Boolean(obligatorio);
    control.name = nombre;
    control.value = registro[nombre] || '';
    if (tipo === 'textarea') control.maxLength = 2000;
    if (tipo === 'text') control.maxLength = nombre === 'nivel' ? 80 : 150;
    if (tipo === 'url') control.maxLength = 255;
    if (nombre === 'foto') {
      control.maxLength = 255;
      control.pattern = 'https://.+|/img/(alexis|mauricio|matias)[.]jpg';
      control.title = 'Usa un enlace HTTPS, /img/alexis.jpg, /img/mauricio.jpg o /img/matias.jpg';
    }
    label.append(control);
    buscar('campos').append(label);
  }
}

async function seleccionar(nombre) {
  const actual = ++version;
  seccion = nombre;
  const esPerfil = nombre === 'perfiles';
  for (const b of buscar('menu').children) b.setAttribute('aria-pressed', String(b.dataset.id === nombre));
  buscar('lista').hidden = esPerfil;
  editor.classList.toggle('amplio', esPerfil);
  abrirEditor(esPerfil ? perfil : {});
  const lista = buscar('registros');
  lista.replaceChildren();
  prepararBusqueda(buscar('filtro'), lista);
  if (esPerfil) return;
  const registros = await api(nombre);
  if (actual !== version) return;
  if (!registros.length) lista.textContent = 'Todavía no hay registros en esta sección.';
  for (const registro of registros) {
    const tarjeta = document.createElement('article');
    const titulo = document.createElement('h3');
    titulo.textContent = registro.nombre || registro.cargo;
    const info = document.createElement('p');
    info.textContent = formularios[nombre][1].slice(1).map(([campo]) => registro[campo]).filter(Boolean).join(' · ');
    const editar = boton('Editar', () => {
      abrirEditor(registro);
      editor.querySelector('input').focus();
    });
    const borrar = boton('Eliminar', () => {
      if (!confirm('¿Eliminar «' + titulo.textContent + '»?')) return;
      ejecutar(async () => {
        await api(nombre + '/' + registro.id, 'DELETE');
        await seleccionar(nombre);
        avisar('Registro eliminado.');
      });
    });
    borrar.className = 'borrar';
    const acciones = document.createElement('div');
    acciones.className = 'fila';
    acciones.append(editar, borrar);
    tarjeta.append(titulo, info, acciones);
    lista.append(tarjeta);
  }
  prepararBusqueda(buscar('filtro'), lista);
}

editor.onsubmit = evento => {
  evento.preventDefault();
  ejecutar(async () => {
    const datos = Object.fromEntries(new FormData(editor));
    const ruta = editando ? seccion + '/' + editando : seccion;
    const resultado = await api(ruta, editando ? 'PUT' : 'POST', datos);
    if (seccion === 'perfiles') {
      perfil = resultado;
      buscar('titular').textContent = perfil.nombre;
    }
    await seleccionar(seccion);
    avisar('Cambios guardados.');
  });
};
buscar('cancelar').onclick = () => abrirEditor();

async function iniciar() {
  const usuario = await api('me');
  perfil = usuario.perfil;
  buscar('titular').textContent = perfil.nombre;
  buscar('vista').href = '/perfil.html?id=' + perfil.id;
  login.hidden = true;
  panel.hidden = false;
  avisar('');
  await seleccionar('perfiles');
}

login.onsubmit = evento => {
  evento.preventDefault();
  ejecutar(async () => {
    const datos = Object.fromEntries(new FormData(login));
    const respuesta = await api('login', 'POST', datos);
    localStorage.setItem(clave, respuesta.token);
    login.reset();
    await iniciar();
  });
};
buscar('salir').onclick = () => ejecutar(async () => {
  try {
    await api('logout', 'POST');
    avisar('Sesión cerrada.');
  } catch {
    avisar('Se eliminó el token local. No se pudo confirmar el cierre en el servidor.', true);
  } finally { volverAlLogin(); }
});
for (const [id, [etiqueta]] of Object.entries(formularios)) {
  const b = boton(etiqueta, () => ejecutar(() => seleccionar(id)));
  b.dataset.id = id;
  buscar('menu').append(b);
}
if (localStorage.getItem(clave)) ejecutar(iniciar);
else volverAlLogin();
