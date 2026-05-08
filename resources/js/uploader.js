// noinspection SpellCheckingInspection

const dropArea = document.getElementById("drop-area")
const fileInput = document.getElementById("image-input")
const preview = document.getElementById("preview")
const errorMsg = document.getElementById("error-message")
const svg = dropArea.querySelector("svg")

const inputStepAndLinks = document.querySelectorAll("input[data-control]")
const btnsPlus = document.querySelectorAll("button[data-plus]")
const actionBtn = document.getElementById("action-button")
const requiredFields = document.querySelectorAll("[required]")
const warning = document.getElementById('warning')
const warnStp = document.getElementById('warn-steps')
const formContainer = document.getElementById("modal-form-container")

const stepLinkSpreed = [...inputStepAndLinks]
const requiredSpreed = [...requiredFields]

const warningContent = warning.innerHTML;

/* ^  ***  Some values than app/Http/Requests/IdeaRequest.php *** */
const MIN_TEXT = 10
const MAX_TEXT = 255

let warmMems  //^ Mesaje de tamaños*/

const checkIsValidRequired = (val, theId=false) => {
  const theMax = theId ? true : val <= MAX_TEXT  //^ not chequing MAX_TEXT for description field
  const checker = val >= MIN_TEXT && theMax
  actionBtn.disabled =  !checker
  if (val < MIN_TEXT) warmMems = `needs Min: ${MIN_TEXT}`
  if (val > MAX_TEXT) warmMems = `has more than Max: ${MAX_TEXT}`
  warnStp.innerHTML = ` 🔴 &nbsp The text ${warmMems} caracters &nbsp 🔴 `
  return checker
}

const checkStepAndLinks = (val, index) => {
  const check =  val === 0 || (val >= MIN_TEXT && val <= MAX_TEXT)
  console.log(btnsPlus[index].id)
  actionBtn.disabled =  !check
  if (check)  checkRequireds()
  if(btnsPlus[index].id === 'button-link') {
    checkUlr()
    return
  }
  if(btnsPlus[index].id !== 'button-link')
      btnsPlus[index].disabled = !check

  warning.disabled = !check
  warnStp.disabled = !warning.disabled
  return check
}
//^ Cheching values when click in any place of form
formContainer.addEventListener("click", (e) => {
  checkRequireds()
})

function checkRequireds(){
  requiredFields.forEach(field => {
    checkIsValidRequired(field.value.length, field.name ==='description')
  })
}

//^ Checkin valid length while typing in required fields.
for(const field of requiredFields){
  field.addEventListener('input', checkRequireds)
}


function checkUlr() {
  const texto = document.getElementById("new-link").value
  const isUrl = /^https?:\/\/([\w-]+\.)+[\w]{2,}(\/\S*)?$/i;

  const noLink = !isUrl.test(texto.trim())
  document.getElementById('button-link').disabled = noLink

  if (noLink) {
    warnStp.innerHTML = " 🔴 &nbsp; &nbsp;  This text is not a valid URL &nbsp; &nbsp; 🔴 "
    warning.disabled = true
  } else {
    warning.disabled = false
  }
  warnStp.disabled = !warning.disabled
}


for (const [idx, field] of inputStepAndLinks.entries()) {
  field.addEventListener('input', () => checkStepAndLinks(field.value.length, idx));


  field.addEventListener('click', () => {
    inputStepAndLinks.forEach((other,index) => {
      if (other !== field) {
              other.value = ''
        btnsPlus[index].disabled = true
      }
    })
      warnStp.disabled = true
      warning.disabled = true

  })
}
/*
function minTextLength(theLength, theId, theValue, index, isRequired = false) {
  const isValid = checkIsValidRequired(theLength, theId === 'description');

  btnsPlus.forEach(btn => btn.disabled = true)
  warnStp.disabled = isValid;
  warning.enabled = isValid
  const suma = [...inputStepAndLinks].reduce((total, element) => {
    return total + element.value.length;
  }, 0);

  //inputIsBlock(suma)

  if (theLength < MIN_TEXT) warmMems = `needs Min: ${MIN_TEXT}`
  if (theLength > MAX_TEXT) warmMems = `has more than Max: ${MAX_TEXT}`
  warnStp.innerHTML = ` 🔴 &nbsp The text ${warmMems} caracters &nbsp 🔴 `

  if (isRequired) {
    warning.innerHTML = ' 🟢 &nbsp;  Create button is activated now &nbsp; 🟢 '
  } else {
    warning.innerHTML = warningContent
  }
/*




//^ ------------  Images Upload ----------- */
// Parámetros de validación Imagen
const MAX_SIZE = 5 * 1024 * 1024
const MAX_WIDTH = 1920
const MAX_HEIGHT = 1600

//^ ---------- HELPERS ---------- */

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

["dragenter", "dragover", "dragleave", "drop"].forEach(name => {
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
