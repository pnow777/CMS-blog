<?php 
$type = $params['type'] ?? 'all';
$results = [
    'entry' => [
        'label' => 'Entries',
        'items' => $params['results']['entries'] ?? [],
        'field' => 'title',
        'url'   => 'adminEntry'
    ],
    'category' => [
        'label' => 'Categories',
        'items' => $params['results']['categories'] ?? [],
        'field' => 'name',
        'url'   => 'adminCategory'
    ],
    'tag' => [
        'label' => 'Tags',
        'items' => $params['results']['tags'] ?? [],
        'field' => 'name',
        'url'   => 'adminTag'
    ]
];

?>
<h1>Search results</h1>

<?php foreach ($results as $key => $config) : ?>
    <?php 
        if ($type !== $key && $type !== 'all') {
            continue;
        }

        $items = $config['items'];
        $label = $config['label'];
        $field = $config['field'];
        $url = $config['url'];

        if ($items) {
            echo "<h3>{$label} (". htmlentities(count($items)) .")</h3>";
            foreach ($items as $item) {
                $url = $url . "&action=show&id={$item['id']}";
                echo '<div><a class="url-style" href="/?controller='.$url.'">' . htmlentities($item[$field]) , '</a></div>';
            }
        } else {
            echo '<div>Not found: ' . htmlentities(strtolower($label)) . '</div>';
        }
    ?>   
<?php endforeach;?>    






