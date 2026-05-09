// noinspection SpellCheckingInspection
import('./uploader-control.js')

const dropArea = document.getElementById("drop-area")
const fileInput = document.getElementById("image-input")
const preview = document.getElementById("preview")
const errorMsg = document.getElementById("error-message")
const svg = dropArea.querySelector("svg")
//^ ------------  Images Upload ----------- */
// Parámetros de validación Imagen
const MAX_SIZE = 5 * 1024 * 1024 // 5 MB
const MAX_WIDTH = 1920
const MAX_HEIGHT = 1600

//^ ---------- HELPERS ---------- */

function showError(msg) {
  if (!errorMsg) return
  errorMsg.textContent = msg
  errorMsg.classList.remove("hidden")
  preview.src = ""
  preview.classList.add("hidden")
  if (svg) svg.classList.remove('hidden'); // Asegurarse de que el SVG vuelva a ser visible si hay un error
}

function clearError() {
  if (!errorMsg) return
  errorMsg.classList.add("hidden")
}

function resetInput() {
  fileInput.value = ""
  // Opcional: si quieres resetear la vista cuando no hay archivo
   preview.classList.add("hidden");
   if (svg) svg.classList.remove("hidden");
}

["dragenter", "dragover", "drop"].forEach(name => {
  dropArea.addEventListener(name, e => e.preventDefault())
})

dropArea.addEventListener("drop", e => {
  dropArea.classList.remove("bg-gray-100/5", "border-white/30"); // Limpiar las clases al soltar
  const file = e.dataTransfer.files[0]
  handleFile(file)
})

dropArea.addEventListener("click", () => fileInput.click())

dropArea.addEventListener(
  "dragover",
  () => dropArea.classList.add("bg-gray-100/5", "border-white/30")
)

dropArea.addEventListener(
  "dragleave",
  e => {
    e.preventDefault();
    dropArea.classList.remove("bg-gray-100/5", "border-white/30");
  }
)

/* ---------- MANEJO DE CAMBIOS ---------- */

fileInput.addEventListener(
  "change",
  () => handleFile(fileInput.files[0])
)

/* ---------- LÓGICA PRINCIPAL ---------- */

function handleFile(file) {
  clearError();
  dropArea.classList.remove("bg-gray-100/5", "border-white/30");
  if (!file) {
    resetInput();
    return;
  }

  if (!file.type.startsWith('image/')) {
    showError('Solo se permiten archivos de imagen.')
    resetInput()
    return
  }

  if (file.size > MAX_SIZE) {
    showError(`La imagen es demasiado grande (${(MAX_SIZE / (1024 * 1024)).toFixed(1)} MB máximo.)`)
    resetInput()
    return
  }

  const reader = new FileReader()

  reader.onloadend = e => createPreview(e.target.result)

  reader.readAsDataURL(file)
}

function createPreview(dataUrl) {
  const img = new Image()
  img.onload = () => validateDimensions(img)
  img.onerror = () => {
    showError("Hubo un error al cargar la imagen. Inténtalo de nuevo.");
    resetInput();
  }
  img.src = dataUrl
}

function validateDimensions(img) {
  const {width, height} = img

  if (width > MAX_WIDTH || height > MAX_HEIGHT) {
    showError(`La imagen excede las dimensiones permitidas: ${MAX_WIDTH}x${MAX_HEIGHT}px`)
    resetInput()
    return
  }

  preview.src = (img.src)
  preview.classList.remove('hidden')

  if (svg) svg.classList.add('hidden')

  clearError()
}
