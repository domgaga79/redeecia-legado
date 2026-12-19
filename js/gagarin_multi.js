'use strict';

function acende_hidden(){
    $(".divTableRow").next(".divTableRow.hidden:first").removeClass("hidden")
}




$( document ).ready(function() {
    
    $(".plus").click(function() {
        acende_hidden()
    });
    
    $('#obs').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#nome_predio').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#cliente').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#endereco').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
    
    
    $('#input_local1').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local2').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local3').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local4').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local5').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local6').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
    
    $('#input_local7').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local8').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local9').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local10').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local11').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local12').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local13').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local14').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local15').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local16').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local17').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local18').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local19').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#input_local20').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#usuario').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#senha').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#email').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#add_user').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#add_senha').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    }); 
    
    $('#add_email').on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
    
});

// ===== Bootstrap Alert (rodapé) com auto-hide =====
function ensureBsAlertArea() {
  let area = document.getElementById('bsAlertArea');
  if (!area) {
    area = document.createElement('div');
    area.id = 'bsAlertArea';

    // Classes do Bootstrap (se o CSS estiver carregado)
    area.className = 'position-fixed bottom-0 start-0 end-0 p-3 d-flex flex-column gap-2';

    document.body.appendChild(area);

    // Fallback via JS caso o CSS do Bootstrap não esteja ativo
    try {
      const pos = window.getComputedStyle(area).position;
      if (pos !== 'fixed') {
        area.style.position = 'fixed';
        area.style.left = '0';
        area.style.right = '0';
        area.style.bottom = '0';
      }
    } catch (e) { /* ignore */ }

    // Garante estar acima do conteúdo
    area.style.zIndex = area.style.zIndex || '1080';
  }
  return area;
}


function bsAlert(msg, type = 'warning', timeoutMs = 3500) {
  const area = ensureBsAlertArea();

  const MAX_ALERTS = 3;

  // Limite de alerts empilhados (remove o mais antigo)
  try {
    const existing = area.querySelectorAll('.alert');
    if (existing.length >= MAX_ALERTS) {
      existing[0].remove();
    }
  } catch (e) { /* ignore */ }

  const alertEl = document.createElement('div');
  // Mantém classes do Bootstrap, mas o fade é garantido via JS (opacity + transition)
  alertEl.className = `alert alert-${type} alert-dismissible shadow`;
  alertEl.setAttribute('role', 'alert');

  // Fade independente do Bootstrap CSS
  alertEl.style.opacity = '0';
  alertEl.style.transition = 'opacity 200ms linear';

  const msgEl = document.createElement('div');
  msgEl.textContent = String(msg);

  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'btn-close';
  btn.setAttribute('aria-label', 'Fechar');

  function closeWithFade() {
    try {
      alertEl.style.opacity = '0';
      window.setTimeout(() => {
        try { alertEl.remove(); } catch (_) {}
      }, 220);
    } catch (e) {
      try { alertEl.remove(); } catch (_) {}
    }
  }

  btn.addEventListener('click', () => closeWithFade());

  alertEl.appendChild(msgEl);
  alertEl.appendChild(btn);

  area.appendChild(alertEl);

  // Fade-in no próximo frame
  (window.requestAnimationFrame || window.setTimeout)(() => {
    try { alertEl.style.opacity = '1'; } catch (e) {}
  }, 0);

  // Expose last alert for debugging
  if (typeof window !== 'undefined') window.__lastBsAlert = alertEl;

  const ms = Number(timeoutMs);
  if (Number.isFinite(ms) && ms > 0) {
    window.setTimeout(() => closeWithFade(), ms);
  }

  return alertEl;
}



// ===== Helpers (formato BR 1.234,56) =====
function numBR(v) {
  if (v === null || v === undefined) return 0;
  if (typeof v === 'number') return Number.isFinite(v) ? v : 0;

  let s = String(v).trim();
  if (!s) return 0;

  // remove espaços e símbolos comuns
  s = s.replace(/\s+/g, '').replace(/[^0-9,\.\-]/g, '');
  if (!s) return 0;

  // Detecta BR vs US quando tem ',' e '.'
  if (s.includes(',') && s.includes('.')) {
    if (s.lastIndexOf(',') > s.lastIndexOf('.')) {
      // BR: '.' milhar, ',' decimal
      s = s.replace(/\./g, '').replace(',', '.');
    } else {
      // US: ',' milhar
      s = s.replace(/,/g, '');
    }
  } else if (s.includes(',')) {
    // BR simples
    s = s.replace(/\./g, '').replace(',', '.');
  } else {
    // só ponto
    s = s.replace(/,/g, '');
  }

  const n = Number(s);
  return Number.isFinite(n) ? n : 0;
}

function fmtBR2(n) {
  const num = numBR(n);
  return num.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function printa() {
  const el = document.getElementById('print');
  if (!el) return;
  const conteudo = el.innerHTML;

  const tela_impressao = window.open('about:blank');
  if (!tela_impressao) return;

  tela_impressao.document.write(conteudo);
  tela_impressao.window.print();
  tela_impressao.window.close();
}

function calcula_area_parc_multi() {
  const valor_total = document.getElementById('valor_total');
  const area_total  = document.getElementById('area_total');

  let areaSum = 0;
  let totalSum = 0;

  for (let i = 1; i <= 20; i++) {
    const comprimento = document.getElementById(`item${i}_comp`);
    const altura      = document.getElementById(`item${i}_alt`);
    const area_parcial = document.getElementById(`item${i}_area_parc`);
    const valor_area_parcial = document.getElementById(`valor_area${i}`);
    const valor_metro_individual = document.getElementById(`valor_metro${i}`);

    if (!comprimento || !altura || !area_parcial || !valor_area_parcial || !valor_metro_individual) continue;

    const c  = numBR(comprimento.value);
    const a  = numBR(altura.value);
    const vm = numBR(valor_metro_individual.value);

    if (c > 0 && a > 0 && vm >= 0) {
      const area = c * a;
      const valor = area * vm;

      area_parcial.value = fmtBR2(area);
      valor_area_parcial.value = fmtBR2(valor);

      areaSum += area;
      totalSum += valor;
    } else {
      area_parcial.value = "";
      valor_area_parcial.value = "";
    }
  }

  if (area_total) area_total.value = fmtBR2(areaSum);

  if (valor_total) {
    valor_total.value = fmtBR2(totalSum);
    // base para descontos sem cumulatividade
    valor_total.setAttribute("data-base", fmtBR2(totalSum));
  }
}

// Desconto sem cumulatividade (se existir select de desconto na tela)
function muda_desconto(total_original) {
  const valor_total = document.getElementById('valor_total');
  const desconto = document.getElementById('select_pagto_desc');
  if (!valor_total || !desconto) return;

  // Base sem desconto: tenta data-base, depois argumento, depois valor atual
  const baseAttr = valor_total.getAttribute('data-base');
  let base = baseAttr ? numBR(baseAttr) : 0;

  if (!base && total_original !== undefined && total_original !== null && String(total_original).trim() !== '') {
    base = numBR(total_original);
  }
  if (!base) base = numBR(valor_total.value);

  valor_total.setAttribute('data-base', fmtBR2(base));

  const pct = numBR(desconto.value);
  const totalComDesconto = base - (pct * base / 100);
  valor_total.value = fmtBR2(totalComDesconto);
}

function verifica_submit(event) {
  const nome_predio = document.getElementById("nome_predio");
  const endereco    = document.getElementById("endereco");
  const malha       = document.getElementById("malha");
  const cor         = document.getElementById("cor");
  const input_local1 = document.getElementById("input_local1");
  const item1_comp  = document.getElementById("item1_comp");
  const item1_alt   = document.getElementById("item1_alt");

  if (!nome_predio || nome_predio.value.trim() === "") {
    bsAlert('Escreva o NOME DO PRÉDIO', 'warning', 4000);
    nome_predio?.focus();
    event.preventDefault();
    return false;
  }

  if (!endereco || endereco.value.trim() === "") {
    bsAlert('Escreva o ENDEREÇO', 'warning', 4000);
    endereco?.focus();
    event.preventDefault();
    return false;
  }

  if (!malha || malha.value.trim() === "") {
    bsAlert('Escolha a MALHA', 'warning', 4000);
    malha?.focus();
    event.preventDefault();
    return false;
  }

  if (!cor || cor.value.trim() === "") {
    bsAlert('Escolha a COR', 'warning', 4000);
    cor?.focus();
    event.preventDefault();
    return false;
  }

  if (!input_local1 || input_local1.value.trim() === "") {
    bsAlert('Escreva o LOCAL DE APLICAÇÃO', 'warning', 4000);
    input_local1?.focus();
    event.preventDefault();
    return false;
  }

  if (!item1_comp || item1_comp.value.trim() === "") {
    bsAlert('Escreva o COMPRIMENTO', 'warning', 4000);
    item1_comp?.focus();
    event.preventDefault();
    return false;
  }

  if (!item1_alt || item1_alt.value.trim() === "") {
    bsAlert('Escreva a ALTURA', 'warning', 4000);
    item1_alt?.focus();
    event.preventDefault();
    return false;
  }

  // No multi, o valor do metro é por linha (valor_metro1, valor_metro2...)
  // Exige pelo menos a linha 1 preenchida:
  const vm1 = document.getElementById("valor_metro1");
  if (!vm1 || vm1.value.trim() === "") {
    bsAlert('Escreva o VALOR DO METRO² (linha 1)', 'warning', 4000);
    vm1?.focus();
    event.preventDefault();
    return false;
  }

  // Se existir hidden para compatibilidade, preenche:
  const valor_metro_send = document.getElementById('valor_metro_send');
  if (valor_metro_send) valor_metro_send.value = vm1.value;

  return true;
}

// ==== Restrições de caracteres (mantendo seu padrão) ====
const ALLOWED_CHARS = "1234567890qwertyuioplkjhgfdsazxcvbnmQWERTYUIOPLKJHGFDSAZXCVBNM()çÇ, .áÁéÉíÍóÓúÚº-";

function bindAllowedCharsById(id, focusOnLoad=false) {
  const el = document.getElementById(id);
  if (!el) return;

  if (focusOnLoad) el.focus();

  el.onkeypress = function(e) {
    const chr = String.fromCharCode(e.which);
    if (ALLOWED_CHARS.indexOf(chr) < 0) return false;
  };
}

// campos principais
bindAllowedCharsById("nome_predio", true);
bindAllowedCharsById("cliente");
bindAllowedCharsById("endereco");

// locais (1..20)
for (let i = 1; i <= 20; i++) {
  bindAllowedCharsById(`input_local${i}`);
}

// Expose helpers globally (for DevTools / inline handlers)
if (typeof window !== 'undefined') {
  window.bsAlert = bsAlert;
  window.ensureBsAlertArea = ensureBsAlertArea;
}

