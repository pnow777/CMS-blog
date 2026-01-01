<?php if (!empty($params['error'])) : ?>
        <div class="alert warning">
            <span class="alert-icon">⚠️</span>
            <?php
                switch ($params['error']) {
                    case "missingdata":
                        echo "<span class='alert-text'>Complete the required fields</span>";
                        break;
                }
            ?>
        </div>
    <?php endif;?>
    <?php if (!empty($params['category'])) : ?>
    <section class="form-wrapper">
        <form method="POST" action="./?controller=adminEntry&action=create" class="form-card" enctype="multipart/form-data">
            <label>
                <span>Post title <span class="required">*</span></span>
                <input type="text" name="title" placeholder="Enter a title">
            </label>

            <label>
                <span>Content of the entry <span class="required">*</span></span>
                <textarea id="editor" name="content" placeholder="Enter content"></textarea>
            </label>

            <label>
                <span>Select a date <span class="required">*</span></span>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>">
            </label>

            <?php if ($params['category']) : ?>
            <label>
                <span>Select a category</span>
                <select class="select-cat" name="category">
                    <?php foreach ($params['category'] as $category) : ?>
                        <option value="<?= htmlentities($category['id']) ?>"><?= htmlentities($category['name']) ?></option>
                    <?php endforeach;?>
                </select>
            </label>
            <?php endif;?>

            <?php if ($params['tags']) : ?>
            <label>
                <span>Select tags</span>
                <select multiple name="tags[]" size="5">
                    <?php foreach ($params['tags'] as $tags) : ?>
                        <option value="<?= htmlentities($tags['id']) ?>"><?= htmlentities($tags['name']) ?></option>
                    <?php endforeach;?>
                </select>
            </label>
            <?php endif;?>

            <label>
                <span>Meta title</span>
                <input type="text" name="metaTitle" placeholder="Enter a  meta title">
            </label>

            <label>
                <span>Meta description</span>
                <input type="text" name="metaDescription" placeholder="Enter a meta description">
            </label>

             <label>
                <span>Slug</span>
                <input type="text" name="slug" placeholder="Enter a slug">
            </label>           

            <label>
                <span>Add a photo <span class="required">*</span></span>
                <input type="file" name="image">
            </label>

            <button type="submit" class="btn primary">Add entry</button>
        </form>
    </section>
    <?php else : ?>
        <div class="post-actions mt25">
            <p>You must add a category to post entries.</p>
            <a class="btn" href="./?controller=adminCategory&action=create">Add category ⬅️</a>
        </div>
    <?php endif;?>    

<?php if (empty($params['tags']) && !empty($params['category'])) : ?>
    <div class="post-actions mt25">
    <a class="btn" href="./?controller=adminTag&action=create">Add tags ⬅️</a>
    </div>
<?php endif;?>

