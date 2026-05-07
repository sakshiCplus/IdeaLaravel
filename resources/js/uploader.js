// noinspection SpellCheckingInspection

const dropArea = document.getElementById("drop-area")
const fileInput = document.getElementById("image-input")
const preview = document.getElementById("preview")
const errorMsg = document.getElementById("error-message")
const svg = dropArea.querySelector("svg")

const inputStepAndLinks = document.querySelectorAll("input[data-control]")
const btnsPlus = document.querySelectorAll("button[data-plus]")
const createBtn = document.getElementById("create-button")
const requiredos = document.querySelectorAll("[required]")
const warning = document.getElementById('warning')
const warnStp = document.getElementById('warn-steps')

/* ***  Some values than app/Http/Requests/StoreIdeaRequest.php *** */
const MIN_TEXT = 10
const MAX_TEXT = 255

const warningContent = warning.innerHTML;

let warmMems
let bloqueo

function inputBloque(bloqueo=false){
  if( bloqueo ) {
    requiredos.forEach(req => req.disabled = true)
  }else{
    requiredos.forEach(req => req.disabled = false)
  }
}


function minTextLength (theLength, theId, theValue, isRequired = false ) {
  const isValid = theLength >= MIN_TEXT && theLength <= MAX_TEXT
  createBtn.disabled = isValid
  btnsPlus.forEach(btn => btn.disabled = !isValid || isRequired)
  warnStp.disabled = isValid ;
  warning.disabled = !warnStp.disabled ;
  bloqueo = inputStepAndLinks[0].value.length + inputStepAndLinks[1].value.length
  inputBloque(bloqueo)




  if(theLength <  MIN_TEXT)  warmMems = "Min: " + MIN_TEXT
  if(theLength >  MAX_TEXT)  warmMems = "Max: " + MAX_TEXT
  warnStp.innerHTML = ` 🔴 &nbsp The text is too ${warmMems} caracters &nbsp 🔴 `

  if(isRequired) {
    warning.innerHTML = ' 🟢 &nbsp;  Create button is activated now &nbsp; 🟢 '
    warning.disabled = isValid
  }else{
    warning.innerHTML= warningContent
  }



  if (theId === "new-link" && isValid) {
    checkUlr(theValue)
  }
}

function checkUlr(texto) {
  const isUrl = /^https?:\/\/([\w-]+\.)+[\w]{2,}(\/\S*)?$/i;
  texto=texto.trim()
  document.getElementById('button-link').disabled = !isUrl.test(texto)

  if (!isUrl.test(texto)) {
    warnStp.innerHTML = " 🔴 &nbsp; &nbsp;  This text is not a valid URL &nbsp; &nbsp; 🔴 "
    warning.disabled = true
  }else {
    warning.disabled = false
  }
  warnStp.disabled = !warning.disabled

}
/*? ***  Title and Descripiton inputs *** */
requiredos.forEach(requi => requi.addEventListener('input', () => {
  minTextLength(requi.value.length, requi.id, requi.value, true);
}))

inputStepAndLinks.forEach( input => {
  input.addEventListener('input', () => {
    minTextLength(input.value.length, input.id, input.value);
  });

  input.addEventListener('click', () => {
    inputStepAndLinks.forEach(other => {
      if (other !== input) other.value = '';
    });
    warning.disabled = true;
    warnStp.disabled = true;
    inputBloque()
    btnsPlus.forEach(btn => btn.disabled = true);
  });
});

btnsPlus.forEach(btn => btn.addEventListener('click', () => {
  warnStp.disabled = true;
  warning.disabled = true
}))


//updateButton()

// Parámetros de validación Imagen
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
