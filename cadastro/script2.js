const colorInput = document.getElementById('corColor');
const colorText = document.getElementById('corText');
colorInput.addEventListener('input', e => colorText.value = e.target.value);

colorText.addEventListener('input', () => {
  const v = colorText.value.trim();
  const nameMap = {
    'azul':'#1E90FF','amarelo':'#FFD700','laranja':'#FFA500','verde':'#228B22',
    'preto':'#000000','branco':'#FFFFFF','cinza':'#adadad','rosa':'#FF69B4',
    'roxo':'#800080','vermelho':'#FF0000','marrom':'#33271c'
  };
  if(/^#([0-9a-f]{6}|[0-9a-f]{3})$/i.test(v)) colorInput.value = v;
  else {
    const key = v.toLowerCase();
    if(nameMap[key]) colorInput.value = nameMap[key];
  }
});

const placa = document.getElementById('placa');
placa.addEventListener('input', onPlacaInput);
placa.addEventListener('blur', onPlacaBlur);

function onPlacaInput(e){
  let v = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g,'');
  let out = '';
  for(let i=0;i<v.length && i<7;i++){
    const c = v[i];
    if(i<=2){
      out += c.replace(/[^A-Z]/g,'');
    } else if(i===3){
      out += '-';
      out += c.replace(/[^0-9]/g,'');
    } else if(i===4){
      out += c.replace(/[^A-Z]/g,'');
    } else {
      out += c.replace(/[^0-9]/g,'');
    }
  }
  e.target.value = out;
}

function onPlacaBlur(e){
  const pattern = /^[A-Z]{3}-\d[A-Z]\d{2}$/;
  setFieldValidity(e.target, pattern.test(e.target.value), 'Formato inválido (AAA-0A00)');
}

function setFieldValidity(el, valid, message){
  // remove existing error
  const existing = el.parentNode.querySelector('small.error');
  if(existing) existing.remove();
  if(!valid){
    const s = document.createElement('small');
    s.className = 'error';
    s.textContent = message;
    el.parentNode.appendChild(s);
  }
}

// Validate year on blur
const ano = document.getElementById('ano');
ano.addEventListener('blur', () => {
  const v = parseInt(ano.value,10);
  const ok = !isNaN(v) && v>=1980 && v<=2025;
  setFieldValidity(ano, ok, 'Informe ano entre 1980 e 2025');
});

// final submit validation
document.getElementById('vehicleForm').addEventListener('submit', function(e){
  // trigger blur validations
  placa.dispatchEvent(new Event('blur'));
  ano.dispatchEvent(new Event('blur'));

  if(!colorText.value) colorText.value = colorInput.value;

  if(!this.checkValidity()){
    e.preventDefault();
    this.reportValidity();
    return;
  }
});