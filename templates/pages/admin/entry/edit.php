<?php
    $entry = $params['entry'] ?? [];
    $currentCategoryId = $entry['category_id'] ?? '';
    $selectedTags = $params['selectedTags'] ?? [];
?>
<?php if ($entry) : ?>
<div class="form-wrapper">
    <form method="POST" action="./?controller=adminEntry&action=edit" class="form-card" enctype="multipart/form-data">
        <input name="id" type="hidden" value="<?= htmlentities($entry['id']) ?>">
        <input name="oldImage" type="hidden" value="<?= htmlentities($entry['file_name']) ?>">
        <label>
            <span>Post title <span class="required">*</span></span>
            <input type="text" name="title" value="<?= htmlentities($entry['title']) ?>" placeholder="Enter a title">
        </label>

        <label>
            <span>Content of the entry <span class="required">*</span></span>
            <textarea id="editor" name="content" placeholder="Enter content"><?= htmlentities($entry['content']) ?></textarea>
        </label>

        <label>
            <span>Select a date <span class="required">*</span></span>
            <input type="date" name="date" value="<?= htmlentities(date('Y-m-d', strtotime($entry['created']))) ?>">
        </label>

        <label>
            <span>Select a category</span>
            <select class="select-cat" name="category">
                <?php foreach ($params['category'] as $category) : ?>
                    <option
                    <?= $currentCategoryId === $category['id'] ? 'selected' : '' ?>
                    value="<?= htmlentities($category['id']) ?>"><?= htmlentities($category['name']) ?></option>
                <?php endforeach;?>
            </select>
        </label>


        <?php if ($params['tags']) : ?>
        <label>
            <span>Select tags</span>
            <select multiple name="tags[]" size="5">
                <?php foreach ($params['tags'] as $tag) : ?>
                    <option
                    <?php
                    if (in_array($tag['id'], $selectedTags)) {
                        echo 'selected';
                    }
                    ?>
                    value="<?= htmlentities($tag['id']) ?>"><?= htmlentities($tag['name']) ?></option>
                <?php endforeach;?>
            </select>
        </label>
        <?php endif;?>

        <label>
            <span>Meta title</span>
            <input type="text" value="<?= htmlentities($entry['meta_title']) ?>" name="metaTitle" placeholder="Enter a  meta title">
        </label>

        <label>
            <span>Meta description</span>
            <input type="text" value="<?= htmlentities($entry['meta_description']) ?>" name="metaDescription" placeholder="Enter a meta description">
        </label>        

        <label>
            <span>Add a photo</span>
            <input type="file" name="image">
        </label>

        <?php if (!empty($entry['file_name'])) : ?>
            <div class="current-image">
                <span>Current photo:</span>
                <img class="edit-post-img" src="/public/uploads/<?= htmlentities($entry['file_name']) ?>" alt="<?= htmlentities($entry['title']) ?>">
            </div>
        <?php endif;?>

        <div class="post-actions">
            <button type="submit" class="btn primary">Edit entry</button>
        </div>
    </form>
</div>
<?php else : ?>
<p>No data to display.</p>
<?php endif;?>



