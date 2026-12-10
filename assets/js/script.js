/**
 * Catálogo de Defeitos e Correções — JavaScript do site.
 *
 *   1. Alternador de tema claro/escuro (salva a escolha no navegador).
 *   2. Animação suave de entrada do catálogo ao trocar de categoria.
 *   3. Botões "Expandir tudo" e "Recolher tudo" das fichas.
 *   4. Fechar a ficha com um fade curto (abrir usa a animação CSS).
 * A busca e os filtros são feitos pelo servidor (formulário GET),
 * então o catálogo funciona mesmo sem JavaScript: o <details> nativo
 * continua abrindo e fechando, só sem o fade.
 */
(function () {
  'use strict';

  /* ---------- Alternador de tema ---------- */
  var btn = document.getElementById('tema-btn');
  var rotulo = document.getElementById('tema-rotulo');
  if (btn && rotulo) {
    // A escolha manual (se houver) vale mais que o padrão claro.
    // Chave nova (v2): escolhas antigas são ignoradas para o site
    // abrir no modo claro por padrão.
    var salvo = null;
    try { salvo = window.localStorage.getItem('catalogo-tema-v2'); } catch (e) { /* sem localStorage */ }
    if (salvo === 'claro' || salvo === 'escuro') {
      document.documentElement.setAttribute('data-tema', salvo);
    }

    function temaAtual() {
      var manual = document.documentElement.getAttribute('data-tema');
      if (manual) return manual;
      return 'claro'; // padrão: o site sempre abre no modo claro
    }
    function atualizarRotulo() {
      var escuro = temaAtual() === 'escuro';
      rotulo.textContent = escuro ? 'Modo claro' : 'Modo escuro';
      btn.setAttribute('aria-pressed', escuro ? 'true' : 'false');
      btn.setAttribute('aria-label', escuro ? 'Mudar para o modo claro' : 'Mudar para o modo escuro');
    }
    btn.addEventListener('click', function () {
      var novo = temaAtual() === 'escuro' ? 'claro' : 'escuro';
      document.documentElement.setAttribute('data-tema', novo);
      try { window.localStorage.setItem('catalogo-tema-v2', novo); } catch (e) { /* sem localStorage */ }
      atualizarRotulo();
    });
    atualizarRotulo();
  }

  /* ---------- Animação de entrada do catálogo ---------- */
  var catalogo = document.getElementById('catalogo');
  if (catalogo) {
    catalogo.classList.add('troca');
  }

  /* ---------- Expandir / recolher todas as fichas ---------- */
  function todasFichas() { return document.querySelectorAll('#catalogo details.entry'); }
  var btnExp = document.getElementById('expandir-tudo');
  var btnRec = document.getElementById('recolher-tudo');
  if (btnExp) {
    btnExp.addEventListener('click', function () {
      todasFichas().forEach(function (d) { d.open = true; });
    });
  }
  if (btnRec) {
    btnRec.addEventListener('click', function () {
      todasFichas().forEach(function (d) { d.open = false; });
    });
  }

  /* ---------- Fechar a ficha com fade suave ---------- */
  /* O <details> nativo fecha de imediato; aqui o corpo some com um
     fade curto antes de fechar de verdade. Abrir deixa o comportamento
     nativo (com a animação CSS de entrada). Com movimento reduzido,
     nada disso roda e o <details> continua nativo. */
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('details.entry').forEach(function (d) {
      var sum = d.querySelector('summary');
      var corpo = d.querySelector('.entry-body');
      if (!sum || !corpo) return;
      sum.addEventListener('click', function (e) {
        if (!d.open) return; // abrindo: comportamento nativo
        e.preventDefault();
        var anim = corpo.animate(
          [{ opacity: 1 }, { opacity: 0 }],
          { duration: 180, easing: 'ease' }
        );
        anim.onfinish = function () { d.open = false; };
      });
    });
  }
})();
