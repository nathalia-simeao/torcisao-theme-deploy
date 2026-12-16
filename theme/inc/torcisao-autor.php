<?php
/**
 * 2026-12 · Caixa de autor (página de autor e fim dos posts).
 *
 * Tudo vem do usuário do WordPress (Usuários → Perfil): nome, LinkedIn (campo do
 * Yoast) e os campos abaixo, na seção "Caixa de autor do blog". Vale para qualquer autor.
 * Sem foto cadastrada, mostra as iniciais; sem bio curta, usa as informações biográficas.
 */
if (!defined('ABSPATH')) exit;

function torcisao_autor_campos() {
    return [
        'torcisao_autor_foto' => ['Foto (URL da imagem na Mídia)', 'url'],
        'torcisao_autor_cargo' => ['Cargo', 'text'],
        'torcisao_autor_bio' => ['Bio curta', 'textarea'],
        'torcisao_autor_genero' => ['Título da caixa nos posts', 'select'],
    ];
}

function torcisao_autor_form($user) {
    echo '<h2>Caixa de autor do blog</h2><table class="form-table" role="presentation">';
    foreach (torcisao_autor_campos() as $key => [$label, $type]) {
        $v = (string) get_user_meta($user->ID, $key, true);
        echo '<tr><th><label for="' . $key . '">' . esc_html($label) . '</label></th><td>';
        if ($type === 'textarea') echo '<textarea id="' . $key . '" name="' . $key . '" rows="4" cols="30">' . esc_textarea($v) . '</textarea>';
        elseif ($type === 'select') echo '<select id="' . $key . '" name="' . $key . '"><option value="m"' . selected($v, 'm', false) . '>Sobre o autor</option><option value="f"' . selected($v, 'f', false) . '>Sobre a autora</option></select>';
        else echo '<input type="' . $type . '" class="regular-text" id="' . $key . '" name="' . $key . '" value="' . esc_attr($v) . '">';
        echo '</td></tr>';
    }
    echo '</table>';
    wp_nonce_field('torcisao_autor', 'torcisao_autor_nonce', false);
}
add_action('show_user_profile', 'torcisao_autor_form');
add_action('edit_user_profile', 'torcisao_autor_form');

function torcisao_autor_salvar($user_id) {
    if (!current_user_can('edit_user', $user_id) || !wp_verify_nonce(sanitize_key($_POST['torcisao_autor_nonce'] ?? ''), 'torcisao_autor')) return;
    foreach (torcisao_autor_campos() as $key => [, $type]) {
        if (!isset($_POST[$key])) continue;
        $v = wp_unslash($_POST[$key]);
        if ($type === 'url') $v = esc_url_raw($v);
        elseif ($type === 'textarea') $v = sanitize_textarea_field($v);
        elseif ($type === 'select') $v = $v === 'f' ? 'f' : 'm';
        else $v = sanitize_text_field($v);
        update_user_meta($user_id, $key, $v);
    }
}
add_action('personal_options_update', 'torcisao_autor_salvar');
add_action('edit_user_profile_update', 'torcisao_autor_salvar');

/* Dados iniciais da Nathalia (uma vez; depois, edite pelo perfil). */
add_action('admin_init', function () {
    if (!current_user_can('edit_users') || get_option('torcisao_autor_inicial') === '1') return;
    $u = get_user_by('slug', 'nathalia');
    if (!$u) return;
    $dados = [
        'torcisao_autor_cargo' => 'Analista de Marketing da Torcisão Trefilados',
        'torcisao_autor_bio' => 'Nathalia Simeão é Analista de Marketing da Torcisão Trefilados e escreve os guias técnicos do blog sobre barras e arames trefilados e hastes de aterramento, revisados com a equipe técnica e comercial da empresa.',
        'torcisao_autor_genero' => 'f',
        'linkedin' => 'https://www.linkedin.com/in/nathaliasimeao/',
    ];
    foreach ($dados as $k => $v) if (!get_user_meta($u->ID, $k, true)) update_user_meta($u->ID, $k, $v);
    update_option('torcisao_autor_inicial', '1', false);
});

/** Imprime a caixa. $no_post: com o título "Sobre a autora". */
function torcisao_autor_caixa($user_id, $no_post = false) {
    $user_id = (int) $user_id;
    $nome = (string) get_the_author_meta('display_name', $user_id);
    if ($nome === '') return;
    $cargo = (string) get_user_meta($user_id, 'torcisao_autor_cargo', true);
    $bio = (string) get_user_meta($user_id, 'torcisao_autor_bio', true) ?: (string) get_the_author_meta('description', $user_id);
    $foto = (string) get_user_meta($user_id, 'torcisao_autor_foto', true);
    $linkedin = (string) get_user_meta($user_id, 'linkedin', true);
    $f = get_user_meta($user_id, 'torcisao_autor_genero', true) === 'f';
    $lang = function_exists('torcisao_request_language') ? torcisao_request_language() : 'pt';
    $titulo = ['en' => 'About the author', 'es' => $f ? 'Sobre la autora' : 'Sobre el autor'][$lang] ?? ($f ? 'Sobre a autora' : 'Sobre o autor');
    $partes = preg_split('/\s+/u', trim($nome));
    $iniciais = mb_strtoupper(mb_substr($partes[0], 0, 1) . (count($partes) > 1 ? mb_substr(end($partes), 0, 1) : ''));
    ?>
<style>.tor-autor{display:flex;align-items:center;gap:24px;padding:26px;border:1px solid var(--tor-article-line,var(--tor-line));border-radius:24px;background:var(--tor-article-card,var(--tor-card));color:var(--tor-article-ink,var(--tor-ink));font-family:Montserrat,Arial,sans-serif}.tor-autor--post{margin-bottom:50px}.tor-autor-foto{flex:0 0 104px;width:104px;height:104px;border-radius:50%;object-fit:cover}.tor-autor-iniciais{display:flex;align-items:center;justify-content:center;background:#ef7b30;color:#fff;font-size:2rem;font-weight:800}.tor-autor h2{margin:0 0 8px;color:#ef7b30;font-size:.72rem;font-weight:850;letter-spacing:.07em;line-height:1.3;text-transform:uppercase}.tor-autor-nome{display:block;font-size:1.2rem;font-weight:800;line-height:1.3}.tor-autor-cargo{display:block;margin-top:3px;font-size:.85rem;font-weight:650;color:var(--tor-article-muted,var(--tor-text))}.tor-autor p{margin:10px 0 0;font-size:.95rem;line-height:1.65}.tor-autor-link{display:inline-flex;align-items:center;gap:7px;margin-top:12px;color:#ef7b30;font-size:.9rem;font-weight:750;text-decoration:underline;text-underline-offset:3px}@media(max-width:600px){.tor-autor{flex-direction:column;align-items:flex-start;gap:16px;padding:22px}.tor-autor--post{margin-bottom:38px}.tor-autor-foto{flex-basis:88px;width:88px;height:88px}}</style>
<section class="tor-autor<?php echo $no_post ? ' tor-autor--post' : ''; ?>" aria-label="<?php echo esc_attr($no_post ? $titulo : $nome); ?>">
    <?php if ($foto) : ?><img class="tor-autor-foto" src="<?php echo esc_url($foto); ?>" alt="<?php echo esc_attr($nome); ?>" width="104" height="104" loading="lazy" decoding="async"><?php else : ?><span class="tor-autor-foto tor-autor-iniciais" aria-hidden="true"><?php echo esc_html($iniciais); ?></span><?php endif; ?>
    <div>
        <?php if ($no_post) : ?><h2><?php echo esc_html($titulo); ?></h2><?php endif; ?>
        <strong class="tor-autor-nome"><?php echo esc_html($nome); ?></strong>
        <?php if ($cargo) : ?><span class="tor-autor-cargo"><?php echo esc_html($cargo); ?></span><?php endif; ?>
        <?php if ($bio) : ?><p><?php echo esc_html($bio); ?></p><?php endif; ?>
        <?php if ($linkedin) : ?><a class="tor-autor-link" href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="me noopener"><i class="bi bi-linkedin" aria-hidden="true"></i>LinkedIn</a><?php endif; ?>
    </div>
</section>
    <?php
}
