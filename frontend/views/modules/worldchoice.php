<?php
$data = $args['data'];
?>

<section data-module="worldchoice">
    <?php foreach ($data['worldbox'] as $world) : ?>
        <?php
        $tag  = !empty($world['link_url']) ? 'a' : 'div';
        $href = !empty($world['link_url']) ? ' href="' . esc_url($world['link_url']) . '"' : '';
        ?>
        <<?= $tag ?> class="world"<?= $href ?>>
            <?php if (!empty($world['icons'])) : ?>
                <div class="icons">
                    <?php foreach ($world['icons'] as $icon) : ?>
                        <?php if (!empty($icon['icon']['src'])) : ?>
                            <img src="<?= esc_url($icon['icon']['src']) ?>" alt="<?= esc_attr($icon['icon']['alt']) ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h3 class="title"><?= esc_html($world['worldtitle']) ?></h3>
            <p class="subtitle"><?= esc_html($world['worldsubtitle']) ?></p>
            <p class="lead"><?= esc_html($world['worldlead']) ?></p>
            <p class="citation"><?= esc_html($world['citation']) ?></p>
        </<?= $tag ?>>
    <?php endforeach; ?>
</section>
