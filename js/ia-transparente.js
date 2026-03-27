/**
 * ia-transparente.js — v1.2.1
 * Gerencia o meta box de Declaração de Uso de IA no admin WordPress
 */
jQuery(document).ready(function ($) {

    var campos = [
        'ia_transparente_geracao_titulos',
        'ia_transparente_geracao_imagens',
        'ia_transparente_geracao_texto',
        'ia_transparente_geracao_midia',
        'ia_transparente_revisao',
        'ia_transparente_checagem'
    ];

    // Pesos de cada campo (espelham o PHP)
    var pesos = {
        ia_transparente_geracao_titulos: { '2': 2 },
        ia_transparente_geracao_imagens: { '3': 3 },
        ia_transparente_geracao_texto:   { '4': 4, '11': 11 },
        ia_transparente_geracao_midia:   { '5': 5 },
        ia_transparente_revisao:         { '1': 1 },
        ia_transparente_checagem:        { '1': 1 }
    };

    var $checkbox  = $('#ia_transparente_nao_declarar');
    var $fields    = $('#ia_admin_fields');
    var $nivelSpan = $('#ia_preview_nivel');

    // --- Habilitar / desabilitar campos ---
    function toggleFields() {
        if ($checkbox.is(':checked')) {
            $fields.addClass('ia-disabled');
        } else {
            $fields.removeClass('ia-disabled');
        }
    }

    // --- Calcular e exibir preview do nível ---
    function atualizarPreview() {
        var total = 0;
        var algumVazio = false;

        $.each(campos, function (i, nome) {
            var val = $('select[name="' + nome + '"]').val();
            if (val === '' || val === null) {
                algumVazio = true;
            } else {
                var peso = (pesos[nome] && pesos[nome][val]) ? pesos[nome][val] : 0;
                total += peso;
            }
        });

        var nivel, classe;

        if (algumVazio) {
            nivel  = 'Preencha todos os campos';
            classe = 'ia-preview-pendente';
        } else if (total === 0) {
            nivel  = 'Autoria Humana Exclusiva';
            classe = 'ia-preview-humano';
        } else if (total <= 3) {
            nivel  = 'Uso Mínimo de IA (pontos: ' + total + ')';
            classe = 'ia-preview-minimo';
        } else if (total <= 8) {
            nivel  = 'Uso Moderado de IA (pontos: ' + total + ')';
            classe = 'ia-preview-moderado';
        } else {
            nivel  = 'Alto Uso de IA (pontos: ' + total + ')';
            classe = 'ia-preview-alto';
        }

        $nivelSpan
            .text(nivel)
            .removeClass('ia-preview-humano ia-preview-minimo ia-preview-moderado ia-preview-alto ia-preview-pendente')
            .addClass(classe);
    }

    // --- Inicialização ---
    if ($checkbox.length) {
        toggleFields();
        $checkbox.on('change', toggleFields);
    }

    // Bind nos selects para atualizar preview em tempo real
    $.each(campos, function (i, nome) {
        $('select[name="' + nome + '"]').on('change', atualizarPreview);
    });

    // Roda uma vez ao carregar para mostrar estado atual
    atualizarPreview();

});
