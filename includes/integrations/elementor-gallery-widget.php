<?php
/**
 * Arquivo: modules/architect/includes/integrations/elementor-gallery-widget.php
 * 
 * Responsável por registrar o Widget nativo da Galeria de Antes/Depois no Elementor,
 * consumindo os dados dinâmicos gerados pelo módulo Architect.
 * 
 * @package VETTRYX_WP_Core
 * @subpackage Architect
 * @author André Ventura
 * @since 1.1.1
 */

// Segurança: Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Verifica se o Elementor está ativo antes de inicializar a classe
if ( ! did_action( 'elementor/loaded' ) ) {
    return;
}

/**
 * Classe do Widget de Galeria do VETTRYX WP para o Elementor
 */
class Vettryx_Architect_Elementor_Gallery extends \Elementor\Widget_Base {

    public function get_name() { 
        return 'vtx_dynamic_gallery'; 
    }
    
    public function get_title() { 
        return 'VETTRYX Galeria (Antes/Depois)'; 
    }
    
    public function get_icon() { 
        return 'eicon-gallery-grid'; 
    }
    
    public function get_categories() { 
        return [ 'general' ]; 
    }

    protected function render() {
        $post_id = get_the_ID();
        
        // Arrays de IDs salvos pelo Architect
        $before_ids = get_post_meta( $post_id, 'vtx_gallery_before', true );
        $after_ids = get_post_meta( $post_id, 'vtx_gallery_after', true );
        
        $has_before = ! empty( $before_ids ) && is_array( $before_ids );
        $has_after = ! empty( $after_ids ) && is_array( $after_ids );

        if ( ! $has_before && ! $has_after ) {
            echo '<div class="vtx-notice">Nenhuma imagem de Antes/Depois cadastrada.</div>';
            return;
        }
        
        // Estrutura HTML e JS da galeria filtrável (já alinhada na solução anterior)
        ?>
        <div class="vtx-elementor-gallery-wrapper">
            <!-- Navegação -->
            <div class="vtx-gallery-tabs" style="display: flex; gap: 10px; margin-bottom: 25px; justify-content: center;">
                <button class="vtx-tab-btn active" data-filter="all" style="padding: 8px 20px; border: 2px solid #222; background: #222; color: #fff; cursor: pointer; border-radius: 4px;">Todos</button>
                <?php if ( $has_before ) : ?>
                    <button class="vtx-tab-btn" data-filter="album-before" style="padding: 8px 20px; border: 2px solid #222; background: transparent; cursor: pointer; border-radius: 4px;">Antes</button>
                <?php endif; ?>
                <?php if ( $has_after ) : ?>
                    <button class="vtx-tab-btn" data-filter="album-after" style="padding: 8px 20px; border: 2px solid #222; background: transparent; cursor: pointer; border-radius: 4px;">Depois</button>
                <?php endif; ?>
            </div>

            <!-- Grid -->
            <div class="vtx-gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
                <?php 
                if ( $has_before ) {
                    foreach ( $before_ids as $id ) {
                        $img_url = wp_get_attachment_image_url( $id, 'large' );
                        echo '<div class="vtx-grid-item album-before all" style="transition: opacity 0.3s ease;"><img src="' . esc_url( $img_url ) . '" style="width: 100%; height: 250px; object-fit: cover; border-radius: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);" loading="lazy" /></div>';
                    }
                }
                if ( $has_after ) {
                    foreach ( $after_ids as $id ) {
                        $img_url = wp_get_attachment_image_url( $id, 'large' );
                        echo '<div class="vtx-grid-item album-after all" style="transition: opacity 0.3s ease;"><img src="' . esc_url( $img_url ) . '" style="width: 100%; height: 250px; object-fit: cover; border-radius: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);" loading="lazy" /></div>';
                    }
                }
                ?>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.vtx-elementor-gallery-wrapper .vtx-tab-btn');
            const items = document.querySelectorAll('.vtx-elementor-gallery-wrapper .vtx-grid-item');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(btn => { btn.style.background = 'transparent'; btn.style.color = '#222'; btn.classList.remove('active'); });
                    tab.style.background = '#222'; tab.style.color = '#fff'; tab.classList.add('active');
                    const filter = tab.getAttribute('data-filter');
                    items.forEach(item => {
                        if (item.classList.contains(filter)) {
                            item.style.display = 'block';
                            setTimeout(() => item.style.opacity = '1', 50); 
                        } else {
                            item.style.opacity = '0';
                            setTimeout(() => item.style.display = 'none', 300);
                        }
                    });
                });
            });
        });
        </script>
        <?php
    }
}

// Inicializa e registra o widget no Elementor
add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    $widgets_manager->register( new Vettryx_Architect_Elementor_Gallery() );
} );
