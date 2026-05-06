const dropArea = document.getElementById("drop-area")
const fileInput = document.getElementById("image-input")
const preview = document.getElementById("preview")
const errorMsg = document.getElementById("error-message")
const svg = dropArea.querySelector("svg")


const dataControl = document.querySelectorAll("input[data-control]")
const dataPlus = document.querySelectorAll("button[data-plus]")
const createBtn = document.getElementById("create-button")

let cantidad = 0;
console.log(dataPlus)

function checkState(valor){

  //console.log(cantidad)
  createBtn.disabled = valor > 0


}


dataPlus.forEach((el, index) => {
  el.addEventListener("click", ()=>
  {
    console.dir( dataControl[index])
    cantidad = cantidad + dataControl[index].value.length
    console.log(cantidad)
    checkState(0)
  })
})


dataControl.forEach((item) => {
  item.addEventListener("input", (e) => {
  checkState(e.target.value.length)
  })
})


// Parámetros de validación
const MAX_SIZE = 5 * 1024 * 1024
const MAX_WIDTH = 1920
const MAX_HEIGHT = 1600

/* ---------- HELPERS ---------- */

function showError(msg) {
  if (!errorMsg) return
  errorMsg.textContent = msg
  errorMsg.classList.remove("hidden")
  preview.src = ""
  preview.classList.add("hidden")
}

function clearError() {
  if (!errorMsg) return
  errorMsg.classList.add("hidden")
}

function resetInput() {
  fileInput.value = ""
}

;["dragenter", "dragover", "dragleave", "drop"].forEach(name => {
  dropArea.addEventListener(name, e => e.preventDefault())
})

dropArea.addEventListener("drop", e => {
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
  () => dropArea.classList.remove("bg-gray-100/5", "border-white/30")
)

/* ---------- MANEJO DE CAMBIOS ---------- */

fileInput.addEventListener(
  "change",
  () => handleFile(fileInput.files[0])
)

/* ---------- LÓGICA PRINCIPAL ---------- */

function handleFile(file) {
  if (!file) return

  if (!file.type.startsWith('image/')) {
    showError('Only image files are allowed')
    resetInput()
    return
  }

  if (file.size > MAX_SIZE) {
    showError(`The image is too large (${Math.round(MAX_SIZE / (1024 * 1024))} MB max.)`)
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
  img.onerror //Aquí para el proceso
  img.src = dataUrl
}

function validateDimensions(img) {
  const {width, height} = img

  if (width > MAX_WIDTH || height > MAX_HEIGHT) {
    showError(`The image is bigger than allowed: ${MAX_WIDTH}x${MAX_HEIGHT}px`)
    resetInput()
    return
  }

  preview.src = (img.src)
  preview.classList.remove('hidden')

  if (svg) svg.classList.add('hidden')

  clearError()
}
