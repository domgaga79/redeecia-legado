//const element = document.querySelector('#logo');
//const interval = setInterval(() => {
//  element.style.transform = `scale(1.1)`;
//  
//  const interval2 = setTimeout(() => {
//      element.style.transform =`scale(1)`;
//  }, 300);
//  
//}, 10000);



'use strict';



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



// Helpers (pt-BR): lê números com vírgula e formata com 2 casas.
// Se já existirem em outro arquivo, não sobrescreve.
if (typeof window !== 'undefined') {
  if (typeof window.numBR !== 'function') {
    window.numBR = function (v) {
      if (v === null || v === undefined) return 0;
      if (typeof v === 'number') return Number.isFinite(v) ? v : 0;
      var s = String(v).trim();
      if (!s) return 0;
      s = s.replace(/\s+/g, '');
      // Remove símbolos comuns (R$, m² etc) sem afetar sinais/pontos/vírgulas
      s = s.replace(/[^0-9,\.\-]/g, '');
      if (!s) return 0;
      // Detecta se é BR (1.234,56) ou US (1,234.56) pelo separador final
      if (s.indexOf(',') !== -1 && s.indexOf('.') !== -1) {
        if (s.lastIndexOf(',') > s.lastIndexOf('.')) {
          // BR: '.' milhar, ',' decimal
          s = s.replace(/\./g, '').replace(',', '.');
        } else {
          // US: ',' milhar, '.' decimal
          s = s.replace(/,/g, '');
        }
      } else if (s.indexOf(',') !== -1) {
        // BR simples: '123,45'
        s = s.replace(/\./g, '').replace(',', '.');
      } else {
        // Só ponto: assume decimal
        s = s.replace(/,/g, '');
      }
      var n = Number(s);
      return Number.isFinite(n) ? n : 0;
    };
  }

  if (typeof window.fmtBR2 !== 'function') {
    window.fmtBR2 = function (n) {
      var num = window.numBR(n);
      var sign = num < 0 ? '-' : '';
      num = Math.abs(num);
      var fixed = num.toFixed(2);
      var parts = fixed.split('.');
      var intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      return sign + intPart + ',' + parts[1];
    };
  }
}

function printa() {
var conteudo = document.getElementById('print').innerHTML;
var tela_impressao = window.open('about:blank');
tela_impressao.document.write(conteudo);
tela_impressao.window.print();
tela_impressao.window.close();
}

function calcula_area_parc() {
    var valor_metro = document.getElementById('valor_metro');
    var valor_total = document.getElementById('valor_total');
    var area_total = document.getElementById('area_total');
    var desconto = document.getElementById('select_pagto_desc');
    
    var valorMetro = numBR(valor_metro ? valor_metro.value : 0);
    var areaSum = 0;
    var totalSum = 0;
    
    if (area_total) area_total.value = fmtBR2(0);
    if (valor_total) valor_total.value = fmtBR2(0);
    
    for (let i = 1; i<=20; i++) {
        var item ='item';
        var texto = item.concat(i);
        var comp = texto.concat('_comp');
        var alt = texto.concat('_alt');
        var area_parc = texto.concat('_area_parc');
        var valor = 'valor_area';
        var valor_area = valor.concat(i);
        
        var comprimento = document.getElementById(comp);
        var altura = document.getElementById(alt);
        var area_parcial = document.getElementById(area_parc);
        var valor_area_parcial = document.getElementById(valor_area);
        
        if (!comprimento || !altura || !area_parcial || !valor_area_parcial) {
            continue;
        }
        
        var c = numBR(comprimento.value);
        var a = numBR(altura.value);
        
        if (c > 0 && a > 0) {
            var area = c * a;
            var valorArea = area * valorMetro;
            
            area_parcial.value = fmtBR2(area);
            valor_area_parcial.value = fmtBR2(valorArea);
            
            areaSum += area;
            totalSum += valorArea;
        } else {
            area_parcial.value = '';
            valor_area_parcial.value = '';
        }
    }
    
    if (area_total) area_total.value = fmtBR2(areaSum);
    if (valor_total) {
        // base (sem desconto) para não descontar em cima de descontado
        valor_total.setAttribute('data-base', fmtBR2(totalSum));
        var pct = desconto ? numBR(desconto.value) : 0;
        var finalTotal = (pct > 0) ? (totalSum - (pct * totalSum / 100)) : totalSum;
        valor_total.value = fmtBR2(finalTotal);
    }
}

function calcula_area_parc_multi() {
    var valor_total = document.getElementById('valor_total');
    var area_total = document.getElementById('area_total');
    var desconto = document.getElementById('select_pagto_desc');
    
    var areaSum = 0;
    var totalSum = 0;
    
    if (area_total) area_total.value = fmtBR2(0);
    if (valor_total) valor_total.value = fmtBR2(0);
    
    for (let i = 1; i<=20; i++) {
        var item ='item';
        var valor = 'valor_area';
        var valor_metro ='valor_metro';
        
        var texto = item.concat(i);
        var comp = texto.concat('_comp');
        var alt = texto.concat('_alt');
        var area_parc = texto.concat('_area_parc');
        var valor_area = valor.concat(i);
        var valor_metro_cada = valor_metro.concat(i);
        
        var comprimento = document.getElementById(comp);
        var altura = document.getElementById(alt);
        var area_parcial = document.getElementById(area_parc);
        var valor_area_parcial = document.getElementById(valor_area);
        var valor_metro_individual = document.getElementById(valor_metro_cada);
        
        if (!comprimento || !altura || !area_parcial || !valor_area_parcial || !valor_metro_individual) {
            continue;
        }
        
        var c = numBR(comprimento.value);
        var a = numBR(altura.value);
        var valorMetroInd = numBR(valor_metro_individual.value);
        
        if (c > 0 && a > 0) {
            var area = c * a;
            var valorArea = area * valorMetroInd;
            
            area_parcial.value = fmtBR2(area);
            valor_area_parcial.value = fmtBR2(valorArea);
            
            areaSum += area;
            totalSum += valorArea;
        } else {
            area_parcial.value = '';
            valor_area_parcial.value = '';
        }
    }
    
    if (area_total) area_total.value = fmtBR2(areaSum);
    if (valor_total) {
        valor_total.setAttribute('data-base', fmtBR2(totalSum));
        var pct = desconto ? numBR(desconto.value) : 0;
        var finalTotal = (pct > 0) ? (totalSum - (pct * totalSum / 100)) : totalSum;
        valor_total.value = fmtBR2(finalTotal);
    }
}

function verifica_submit(event) {
    if (document.getElementById("nome_predio").value === "") {
        bsAlert('Escreva o NOME DO PRÉDIO', 'warning', 4000);
        event.preventDefault();
        document.getElementById("nome_predio").focus();
    }
    
    else if (document.getElementById("endereco").value === "") {
        bsAlert('Escreva o ENDEREÇO', 'warning', 4000);
        event.preventDefault();
        document.getElementById("endereco").focus();
    }
    
    else if (document.getElementById("malha").value === "") {
        bsAlert('Escolha a MALHA', 'warning', 4000);
        event.preventDefault();
        document.getElementById("malha").focus();
    }
    
    else if (document.getElementById("cor").value === "") {
        bsAlert('Escolha a COR', 'warning', 4000);
        event.preventDefault();
        document.getElementById("cor").focus();
    }
    
    else if (document.getElementById("input_local1").value === "") {
        bsAlert('Escreva o LOCAL DE APLICAÇÃO', 'warning', 4000);
        event.preventDefault();
        document.getElementById("input_local1").focus();
    }
    
    else if (document.getElementById("item1_comp").value === "") {
        bsAlert('Escreva o COMPRIMENTO', 'warning', 4000);
        event.preventDefault();
        document.getElementById("item1_comp").focus();
    }
    
    else if (document.getElementById("item1_alt").value === "") {
        bsAlert('Escreva a ALTURA', 'warning', 4000);
        event.preventDefault();
        document.getElementById("item1_alt").focus();
    }
    
    else {
        var vm = document.getElementById("valor_metro");
        var vm1 = document.getElementById("valor_metro1"); // pode não existir em algumas telas
        var vmV = vm ? vm.value.trim() : "";
        var vm1V = vm1 ? vm1.value.trim() : "";
        
        // Se existir vm1 na tela, valida os dois. Se não existir, valida só vm.
        if (!vmV || (vm1 && !vm1V)) {
            bsAlert('Escreva o VALOR DO METRO²', 'warning', 4000);
            event.preventDefault();
            (vm || vm1).focus();
            return;
        }
        
        var valor_metro_send = document.getElementById('valor_metro_send');
        if (valor_metro_send) {
            // prioriza valor_metro (tela simples). Se não existir, usa valor_metro1.
            valor_metro_send.value = vm ? vm.value : (vm1 ? vm1.value : '');
        }
    }
}

function acende_hidden(){
    if (typeof window !== 'undefined' && window.jQuery) { $('.divTableRow').next('.divTableRow.hidden:first').removeClass('hidden'); }
}

if (typeof window !== 'undefined' && window.jQuery) {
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
} else {
  console.warn('jQuery não carregou: handlers não inicializados em gagarin.js');
}

function tira_aspas(nr_field){
    //bsAlert(nr_field, 'info', 2500);
    $('#fieldusuario'+nr_field).on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
    
    $('#fieldsenha'+nr_field).on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
    
    $('#fieldemail'+nr_field).on('keyup input', function (e) {
        this.value = this.value.replace(/[`'"]/g, "");
    });
}

function muda_desconto(total_original){
    var valor_total = document.getElementById('valor_total');
    var desconto = document.getElementById('select_pagto_desc');
    if (!valor_total || !desconto) return;
    
    // Base sem desconto: tenta data-base, depois argumento, depois o valor atual do campo
    var baseAttr = valor_total.getAttribute('data-base');
    var totalBase = baseAttr ? numBR(baseAttr) : 0;
    if (!totalBase) {
        if (total_original !== undefined && total_original !== null && String(total_original).trim() !== '') {
            totalBase = numBR(total_original);
        }
    }
    if (!totalBase) {
        totalBase = numBR(valor_total.value);
    }
    
    // guarda base para troca de porcentagem sem efeito cumulativo
    valor_total.setAttribute('data-base', fmtBR2(totalBase));
    
    var pct = numBR(desconto.value);
    var totalComDesconto = totalBase - (pct * totalBase / 100);
    valor_total.value = fmtBR2(totalComDesconto);
}

// Expose helpers globally (for DevTools / inline handlers)
if (typeof window !== 'undefined') {
  window.bsAlert = bsAlert;
  window.ensureBsAlertArea = ensureBsAlertArea;
}

