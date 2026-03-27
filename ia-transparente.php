<?php
/**
 * Plugin Name: Declaração de Uso de IA
 * Plugin URI:  https://agenzia.inf.br
 * Description: Plugin para gerar declarações completas sobre o uso de IA.
 * Version:     1.2.1
 * Author:      Eduardo Nunomura
 * License:     GPL2 or later
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Scripts
add_action( 'admin_enqueue_scripts', 'ia_transparente_enqueue_scripts' );
function ia_transparente_enqueue_scripts( $hook ) {
    if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) return;
    wp_enqueue_script(
        'ia-transparente-script',
        plugin_dir_url(__FILE__) . 'js/ia-transparente.js',
        array('jquery'), '1.2.1', true
    );
}

// CSS front-end (posts públicos)
add_action( 'wp_enqueue_scripts', 'ia_transparente_enqueue_styles' );
function ia_transparente_enqueue_styles() {
    if ( is_singular() ) {
        wp_enqueue_style(
            'ia-transparente-style',
            plugin_dir_url(__FILE__) . 'css/ia-transparente.css',
            array(), '1.2.1'
        );
    }
}

// CSS inline no admin — máxima prioridade, sem dependência de arquivo externo
add_action( 'admin_head', 'ia_transparente_admin_inline_css' );
function ia_transparente_admin_inline_css() {
    $screen = get_current_screen();
    if ( ! $screen || ! in_array( $screen->id, array( 'post', 'page' ) ) ) return;
    ?>
    <style id="ia-transparente-admin-css">
    /* Wrapper geral */
    #ia_transparente_meta_box .ia-admin-wrapper {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
        font-size: 13px !important;
        color: #1e1e1e !important;
        max-width: 600px !important;
        margin: 0 auto !important;
    }

    /* Checkbox não declarar */
    #ia_transparente_meta_box .ia-admin-nao-declarar {
        background: #fff8f8 !important;
        border: 1px solid #f0c0c0 !important;
        border-radius: 6px !important;
        padding: 10px 14px !important;
        margin-bottom: 14px !important;
    }
    #ia_transparente_meta_box .ia-admin-checkbox-label {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        cursor: pointer !important;
        font-weight: 500 !important;
        color: #c0392b !important;
    }
    #ia_transparente_meta_box .ia-admin-checkbox-label input[type="checkbox"] {
        width: 15px !important;
        height: 15px !important;
        margin: 0 !important;
        accent-color: #c0392b !important;
    }

    /* Container principal dos campos */
    #ia_transparente_meta_box .ia-admin-fields {
        background: #f5f5f0 !important;
        border: 1px solid #dde1e7 !important;
        border-radius: 8px !important;
        padding: 14px !important;
    }
    #ia_transparente_meta_box .ia-admin-fields.ia-disabled {
        opacity: 0.45 !important;
        pointer-events: none !important;
    }

    /* Faixa de introdução */
    #ia_transparente_meta_box .ia-admin-intro {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: #eef2ff !important;
        border-left: 4px solid #4f46e5 !important;
        border-radius: 4px !important;
        padding: 8px 12px !important;
        margin-bottom: 14px !important;
        font-size: 12px !important;
        color: #3730a3 !important;
        font-weight: 500 !important;
    }
    #ia_transparente_meta_box .ia-admin-intro-icon {
        font-size: 15px !important;
    }

    /* Grid de campos — linha por linha */
    #ia_transparente_meta_box .ia-admin-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 7px !important;
    }
    #ia_transparente_meta_box .ia-admin-field {
        background: #ffffff !important;
        border: 1px solid #dde1e7 !important;
        border-radius: 6px !important;
        padding: 7px 12px !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }
    #ia_transparente_meta_box .ia-admin-field:hover {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 2px rgba(79,70,229,0.08) !important;
    }

    /* Label inline */
    #ia_transparente_meta_box .ia-admin-label {
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
        font-weight: 600 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
        color: #555f6e !important;
        white-space: nowrap !important;
        min-width: 140px !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    #ia_transparente_meta_box .ia-admin-label-icon {
        font-size: 13px !important;
    }
    #ia_transparente_meta_box .ia-admin-tooltip {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 14px !important;
        height: 14px !important;
        border-radius: 50% !important;
        background: #dde1e7 !important;
        color: #555f6e !important;
        font-size: 9px !important;
        font-weight: 700 !important;
        cursor: help !important;
        text-decoration: none !important;
    }

    /* Select compacto */
    #ia_transparente_meta_box .ia-admin-select {
        width: 200px !important;
        max-width: 200px !important;
        min-width: 200px !important;
        padding: 5px 8px !important;
        border: 1px solid #c8d0da !important;
        border-radius: 5px !important;
        background: #fff !important;
        font-size: 12.5px !important;
        color: #1e1e1e !important;
        cursor: pointer !important;
        height: auto !important;
        line-height: normal !important;
        box-shadow: none !important;
    }
    #ia_transparente_meta_box .ia-admin-select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 2px rgba(79,70,229,0.15) !important;
        outline: none !important;
    }

    /* Seções IAs e Justificativa */
    #ia_transparente_meta_box .ia-admin-section {
        background: #ffffff !important;
        border: 1px solid #dde1e7 !important;
        border-radius: 6px !important;
        padding: 12px 14px !important;
        margin-top: 10px !important;
    }
    #ia_transparente_meta_box .ia-admin-section-title {
        font-weight: 700 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
        color: #555f6e !important;
        margin-bottom: 10px !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
    }

    /* Checkboxes de IAs */
    #ia_transparente_meta_box .ia-admin-checkboxes {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 7px !important;
    }
    #ia_transparente_meta_box .ia-admin-checkboxes label {
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
        background: #f8f9fa !important;
        border: 1px solid #dde1e7 !important;
        border-radius: 20px !important;
        padding: 4px 10px !important;
        font-size: 12px !important;
        cursor: pointer !important;
        font-weight: normal !important;
        color: #1e1e1e !important;
    }
    #ia_transparente_meta_box .ia-admin-checkboxes label:hover {
        border-color: #4f46e5 !important;
        background: #eef2ff !important;
    }
    #ia_transparente_meta_box .ia-admin-checkboxes input[type="checkbox"] {
        width: 13px !important;
        height: 13px !important;
        margin: 0 !important;
        accent-color: #4f46e5 !important;
    }

    /* Campo Outras */
    #ia_transparente_meta_box .ia-admin-outras {
        margin-top: 8px !important;
    }
    #ia_transparente_meta_box .ia-admin-outras-label {
        font-size: 12px !important;
        color: #555f6e !important;
        margin-bottom: 4px !important;
        display: block !important;
    }
    #ia_transparente_meta_box .ia-admin-outras input[type="text"] {
        width: 100% !important;
        max-width: 340px !important;
        padding: 5px 9px !important;
        border: 1px solid #c8d0da !important;
        border-radius: 5px !important;
        font-size: 12.5px !important;
        color: #1e1e1e !important;
        box-sizing: border-box !important;
        background: #fff !important;
    }

    /* Textarea justificativa */
    #ia_transparente_meta_box .ia-admin-textarea {
        width: 100% !important;
        max-width: 100% !important;
        padding: 7px 10px !important;
        border: 1px solid #c8d0da !important;
        border-radius: 5px !important;
        font-size: 12.5px !important;
        color: #1e1e1e !important;
        resize: vertical !important;
        min-height: 70px !important;
        box-sizing: border-box !important;
        font-family: inherit !important;
        background: #fff !important;
    }

    /* Preview do nível */
    #ia_transparente_meta_box .ia-admin-preview {
        margin-top: 12px !important;
        background: #ffffff !important;
        border: 1px solid #dde1e7 !important;
        border-radius: 6px !important;
        padding: 8px 14px !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        font-size: 12px !important;
    }
    #ia_transparente_meta_box .ia-admin-preview-label {
        font-weight: 600 !important;
        color: #555f6e !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
        font-size: 11px !important;
        white-space: nowrap !important;
    }
    #ia_transparente_meta_box .ia-admin-preview-value {
        font-weight: 700 !important;
        font-size: 13px !important;
    }
    #ia_transparente_meta_box .ia-preview-humano   { color: #2d6a4f !important; }
    #ia_transparente_meta_box .ia-preview-minimo   { color: #2A9D8F !important; }
    #ia_transparente_meta_box .ia-preview-moderado { color: #b7791f !important; }
    #ia_transparente_meta_box .ia-preview-alto     { color: #c0392b !important; }
    #ia_transparente_meta_box .ia-preview-pendente { color: #888 !important; font-weight: 400 !important; font-style: italic !important; }
    </style>
    <?php
}

// Meta Box
add_action( 'add_meta_boxes', 'ia_transparente_add_meta_box' );
function ia_transparente_add_meta_box() {
    foreach ( array( 'post', 'page' ) as $type ) {
        add_meta_box(
            'ia_transparente_meta_box',
            'Declaração de Uso de IA',
            'ia_transparente_meta_box_callback',
            $type, 'normal', 'high'
        );
    }
}

function ia_transparente_meta_box_callback( $post ) {
    wp_nonce_field( 'ia_transparente_save_full', 'ia_transparente_nonce' );

    $ias_opcoes = array('ChatGPT', 'Claude', 'Gemini', 'Copilot', 'Llama', 'Perplexity', 'MidJourney', 'DALL-E');
    $ias_salvas = get_post_meta($post->ID, '_ia_transparente_ias_utilizadas', true);
    if ( ! is_array($ias_salvas) ) $ias_salvas = array();

    $data = array(
        'nao_declarar'  => get_post_meta($post->ID, '_ia_transparente_nao_declarar',   true),
        'pauta'         => get_post_meta($post->ID, '_ia_transparente_geracao_titulos', true),
        'apuracao'      => get_post_meta($post->ID, '_ia_transparente_geracao_imagens', true),
        'texto'         => get_post_meta($post->ID, '_ia_transparente_geracao_texto',   true),
        'midia'         => get_post_meta($post->ID, '_ia_transparente_geracao_midia',   true),
        'revisao'       => get_post_meta($post->ID, '_ia_transparente_revisao',         true),
        'checagem'      => get_post_meta($post->ID, '_ia_transparente_checagem',        true),
        'ias_outras'    => get_post_meta($post->ID, '_ia_transparente_ias_outras',      true),
        'justificativa' => get_post_meta($post->ID, '_ia_transparente_justificativa',   true),
    );
    ?>
    <div class="ia-admin-wrapper">

        <div class="ia-admin-nao-declarar">
            <label class="ia-admin-checkbox-label">
                <input type="checkbox"
                    name="ia_transparente_nao_declarar"
                    id="ia_transparente_nao_declarar"
                    value="1"
                    <?php checked($data['nao_declarar'], '1'); ?>>
                <span>Não desejo declarar o uso de IA neste conteúdo</span>
            </label>
        </div>

        <div class="ia-admin-fields" id="ia_admin_fields">

            <div class="ia-admin-intro">
                <span class="ia-admin-intro-icon">🤖</span>
                <span>Informe como a Inteligência Artificial foi utilizada na produção desta matéria.</span>
            </div>

            <div class="ia-admin-grid">

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_geracao_titulos">
                        <span class="ia-admin-label-icon">📋</span>
                        Pauta
                        <span class="ia-admin-tooltip" title="A ideia ou ângulo da matéria foi sugerido por IA?">?</span>
                    </label>
                    <select name="ia_transparente_geracao_titulos" id="ia_transparente_geracao_titulos" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['pauta'], '0'); ?>>👤 Humana</option>
                        <option value="2" <?php selected($data['pauta'], '2'); ?>>🤖 Auxílio de IA</option>
                    </select>
                </div>

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_geracao_imagens">
                        <span class="ia-admin-label-icon">🔍</span>
                        Apuração
                        <span class="ia-admin-tooltip" title="A pesquisa e coleta de informações contou com auxílio de IA?">?</span>
                    </label>
                    <select name="ia_transparente_geracao_imagens" id="ia_transparente_geracao_imagens" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['apuracao'], '0'); ?>>👤 Humana</option>
                        <option value="3" <?php selected($data['apuracao'], '3'); ?>>🤖 Auxílio de IA</option>
                    </select>
                </div>

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_geracao_texto">
                        <span class="ia-admin-label-icon">✍️</span>
                        Texto
                        <span class="ia-admin-tooltip" title="A escrita do texto foi feita ou auxiliada por IA?">?</span>
                    </label>
                    <select name="ia_transparente_geracao_texto" id="ia_transparente_geracao_texto" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['texto'], '0'); ?>>👤 Humano</option>
                        <option value="4" <?php selected($data['texto'], '4'); ?>>🤖 Auxílio de IA</option>
                        <option value="11" <?php selected($data['texto'], '11'); ?>>🤖 Gerado integralmente por IA</option>
                    </select>
                </div>

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_geracao_midia">
                        <span class="ia-admin-label-icon">🖼️</span>
                        Imagens / Gráficos
                        <span class="ia-admin-tooltip" title="As imagens ou gráficos foram gerados por IA?">?</span>
                    </label>
                    <select name="ia_transparente_geracao_midia" id="ia_transparente_geracao_midia" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['midia'], '0'); ?>>👤 Humano / Autoral</option>
                        <option value="5" <?php selected($data['midia'], '5'); ?>>🤖 Gerado por IA</option>
                    </select>
                </div>

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_revisao">
                        <span class="ia-admin-label-icon">✅</span>
                        Revisão / Edição
                        <span class="ia-admin-tooltip" title="A revisão gramatical ou de estilo do texto contou com IA?">?</span>
                    </label>
                    <select name="ia_transparente_revisao" id="ia_transparente_revisao" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['revisao'], '0'); ?>>👤 Humana</option>
                        <option value="1" <?php selected($data['revisao'], '1'); ?>>🤖 Auxílio de IA</option>
                    </select>
                </div>

                <div class="ia-admin-field">
                    <label class="ia-admin-label" for="ia_transparente_checagem">
                        <span class="ia-admin-label-icon">🔎</span>
                        Checagem de Fatos
                        <span class="ia-admin-tooltip" title="A verificação de fatos, datas ou informações contou com auxílio de IA?">?</span>
                    </label>
                    <select name="ia_transparente_checagem" id="ia_transparente_checagem" class="ia-admin-select">
                        <option value="">Selecione...</option>
                        <option value="0" <?php selected($data['checagem'], '0'); ?>>👤 Humana</option>
                        <option value="1" <?php selected($data['checagem'], '1'); ?>>🤖 Auxílio de IA</option>
                    </select>
                </div>

            </div><!-- .ia-admin-grid -->

            <!-- IAs Utilizadas -->
            <div class="ia-admin-section">
                <div class="ia-admin-section-title">
                    <span>🛠️</span> IAs Utilizadas
                </div>
                <div class="ia-admin-checkboxes">
                    <?php foreach ($ias_opcoes as $ia) : ?>
                    <label>
                        <input type="checkbox"
                            name="ia_transparente_ias_utilizadas[]"
                            value="<?php echo esc_attr($ia); ?>"
                            <?php checked(in_array($ia, $ias_salvas), true); ?>>
                        <?php echo esc_html($ia); ?>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="ia-admin-outras">
                    <span class="ia-admin-outras-label">Outras (separe por vírgula):</span>
                    <input type="text"
                        name="ia_transparente_ias_outras"
                        value="<?php echo esc_attr($data['ias_outras']); ?>"
                        placeholder="Ex: Grok, Mistral...">
                </div>
            </div>

            <!-- Justificativa -->
            <div class="ia-admin-section">
                <div class="ia-admin-section-title">
                    <span>📝</span> Justificativa do Uso de IA <span style="font-weight:400;font-style:italic;text-transform:none;">(opcional)</span>
                </div>
                <textarea
                    name="ia_transparente_justificativa"
                    class="ia-admin-textarea"
                    placeholder="Descreva brevemente como e por que a IA foi utilizada na produção desta matéria..."><?php echo esc_textarea($data['justificativa']); ?></textarea>
            </div>

            <!-- Preview -->
            <div class="ia-admin-preview" id="ia_admin_preview">
                <span class="ia-admin-preview-label">Nível estimado:</span>
                <span class="ia-admin-preview-value" id="ia_preview_nivel">Preencha os campos acima</span>
            </div>

        </div><!-- .ia-admin-fields -->
    </div><!-- .ia-admin-wrapper -->
    <?php
}

// Salvar
add_action( 'save_post', 'ia_transparente_save_full' );
function ia_transparente_save_full( $post_id ) {
    if ( !isset($_POST['ia_transparente_nonce']) || !wp_verify_nonce($_POST['ia_transparente_nonce'], 'ia_transparente_save_full') ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;

    if ( isset($_POST['ia_transparente_nao_declarar']) ) {
        update_post_meta($post_id, '_ia_transparente_nao_declarar', '1');
    } else {
        delete_post_meta($post_id, '_ia_transparente_nao_declarar');
    }

    $campos_originais = array('geracao_titulos', 'geracao_imagens', 'geracao_texto', 'geracao_midia');
    foreach ($campos_originais as $c) {
        $key = 'ia_transparente_' . $c;
        if ( isset($_POST[$key]) ) {
            update_post_meta($post_id, '_ia_transparente_' . $c, sanitize_text_field($_POST[$key]));
        }
    }

    $campos_novos = array('revisao', 'checagem', 'ias_outras');
    foreach ($campos_novos as $c) {
        $key = 'ia_transparente_' . $c;
        if ( isset($_POST[$key]) ) {
            update_post_meta($post_id, '_ia_transparente_' . $c, sanitize_text_field($_POST[$key]));
        }
    }

    if ( isset($_POST['ia_transparente_ias_utilizadas']) && is_array($_POST['ia_transparente_ias_utilizadas']) ) {
        $ias = array_map('sanitize_text_field', $_POST['ia_transparente_ias_utilizadas']);
        update_post_meta($post_id, '_ia_transparente_ias_utilizadas', $ias);
    } else {
        update_post_meta($post_id, '_ia_transparente_ias_utilizadas', array());
    }

    if ( isset($_POST['ia_transparente_justificativa']) ) {
        update_post_meta($post_id, '_ia_transparente_justificativa', sanitize_textarea_field($_POST['ia_transparente_justificativa']));
    }
}

// Exibição no front-end
add_filter( 'the_content', 'ia_transparente_display_full', 99 );
function ia_transparente_display_full( $content ) {
    if ( !is_singular() ) return $content;

    $post_id = get_the_ID();

    if ( get_post_meta($post_id, '_ia_transparente_nao_declarar', true) == '1' ) {
        $box  = "<div class='ia-transparente-declaration ia-fundo-nao-declarado'>";
        $box .= "<div class='ia-transparente-header'><div class='ia-transparente-icon'>🤖</div><div class='ia-transparente-title'>UTILIZAÇÃO DE IA</div></div>";
        $box .= "<div class='ia-transparente-level'>Não Declarado</div>";
        $box .= "<p>Os autores optaram por não informar o nível de uso de IA neste conteúdo.</p>";
        $box .= "</div>";
        return $content . $box;
    }

    $campos_raw = array(
        get_post_meta($post_id, '_ia_transparente_geracao_titulos', true),
        get_post_meta($post_id, '_ia_transparente_geracao_imagens', true),
        get_post_meta($post_id, '_ia_transparente_geracao_texto',   true),
        get_post_meta($post_id, '_ia_transparente_geracao_midia',   true),
        get_post_meta($post_id, '_ia_transparente_revisao',         true),
        get_post_meta($post_id, '_ia_transparente_checagem',        true),
    );

    if ( implode('', $campos_raw) === '' ) {
        $box  = "<div class='ia-transparente-declaration ia-fundo-pendente'>";
        $box .= "<div class='ia-transparente-header'><div class='ia-transparente-icon'>⚠️</div><div class='ia-transparente-title'>UTILIZAÇÃO DE IA</div></div>";
        $box .= "<p>⚠️ Pendente: Este conteúdo ainda não teve seu nível de transparência de IA declarado pelo autor.</p>";
        $box .= "</div>";
        return $content . $box;
    }

    $p = (int) $campos_raw[0];
    $a = (int) $campos_raw[1];
    $t = (int) $campos_raw[2];
    $m = (int) $campos_raw[3];
    $r = (int) $campos_raw[4];
    $c = (int) $campos_raw[5];

    $total = $p + $a + $t + $m + $r + $c;

    if ( $total == 0 ) {
        $classe = 'ia-fundo-fefae0';
        $nivel  = 'Autoria Humana Exclusiva';
        $desc   = 'Este conteúdo foi produzido integralmente por humanos, sem uso de IA em nenhuma etapa.';
    } elseif ( $total <= 3 ) {
        $classe = 'ia-fundo-2A9D8F';
        $nivel  = 'Uso Mínimo de IA';
        $desc   = 'A IA foi utilizada apenas para suporte pontual, com controle editorial humano integral.';
    } elseif ( $total <= 8 ) {
        $classe = 'ia-fundo-E9C46A';
        $nivel  = 'Uso Moderado de IA';
        $desc   = 'A IA auxiliou de forma significativa em etapas da produção deste conteúdo.';
    } else {
        $classe = 'ia-fundo-E76F51';
        $nivel  = 'Alto Uso de IA';
        $desc   = 'A IA teve participação expressiva na produção deste conteúdo.';
    }

    $itens = array();
    if ( $p > 0 ) $itens[] = '📋 Pauta: auxílio de IA';
    if ( $a > 0 ) $itens[] = '🔍 Apuração: auxílio de IA';
    if ( $t > 0 ) $itens[] = '✍️ Texto: ' . ($t >= 11 ? 'gerado integralmente por IA' : 'auxílio de IA');
    if ( $m > 0 ) $itens[] = '🖼️ Imagens/Gráficos: gerados por IA';
    if ( $r > 0 ) $itens[] = '✅ Revisão/Edição: auxílio de IA';
    if ( $c > 0 ) $itens[] = '🔎 Checagem de fatos: auxílio de IA';

    $box  = "<div class='ia-transparente-declaration $classe'>";
    $box .= "<div class='ia-transparente-header'><div class='ia-transparente-icon'>🤖</div><div class='ia-transparente-title'>UTILIZAÇÃO DE IA</div></div>";
    $box .= "<div class='ia-transparente-level'>$nivel</div>";
    $box .= "<p>$desc</p>";

    if ( !empty($itens) ) {
        $box .= "<ul>";
        foreach ($itens as $item) $box .= "<li>$item</li>";
        $box .= "</ul>";
    }

    $ias_salvas = get_post_meta($post_id, '_ia_transparente_ias_utilizadas', true);
    $ias_outras = get_post_meta($post_id, '_ia_transparente_ias_outras',     true);
    $todas_ias  = array();
    if ( is_array($ias_salvas) && !empty($ias_salvas) ) $todas_ias = array_merge($todas_ias, $ias_salvas);
    if ( !empty($ias_outras) ) {
        $extras = array_map('trim', explode(',', $ias_outras));
        $todas_ias = array_merge($todas_ias, $extras);
    }
    if ( !empty($todas_ias) ) {
        $box .= "<div class='ia-transparente-ias'>";
        $box .= "<span class='ia-transparente-ias-label'>🛠️ Ferramentas utilizadas:</span> ";
        $box .= "<span class='ia-transparente-ias-lista'>" . implode(', ', array_map('esc_html', $todas_ias)) . "</span>";
        $box .= "</div>";
    }

    $justificativa = get_post_meta($post_id, '_ia_transparente_justificativa', true);
    if ( !empty($justificativa) ) {
        $box .= "<div class='ia-transparente-justificativa'>";
        $box .= "<span class='ia-transparente-just-label'>📝 Justificativa:</span> ";
        $box .= "<span>" . esc_html($justificativa) . "</span>";
        $box .= "</div>";
    }

    $box .= "</div>";
    return $content . $box;
}
