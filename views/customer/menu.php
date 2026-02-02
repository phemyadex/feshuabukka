<?php include 'views/templates/header.php'; ?>

<div class="container-fluid bg-light mt-0">
    <div class="container text-center">
        <h1 class="display-4 mb-4">Our Menu</h1>
        <marquee class="text-danger fw-bold">
            Welcome to Feshua Bukka — we respect your appetite!
        </marquee>
    </div>
</div>

<?php
// Group foods by category
$groupedFoods = array();
foreach ($foods as $food) {
    $groupedFoods[$food['category_name']][] = $food;
}
?>

<div class="container-fluid menu py-6">
    <div class="container">

        <!-- Category Tabs -->
        <ul class="nav nav-pills d-inline-flex justify-content-center mb-5">
            <?php $i = 0; foreach ($groupedFoods as $category => $items): ?>
                <li class="nav-item p-2">
                    <a class="d-flex py-2 mx-2 border border-primary bg-white rounded-pill <?=($i==0?'active':'')?>"
                       data-bs-toggle="pill"
                       href="#tab-<?=$i?>">
                        <span class="text-dark" style="width:150px;  text-align: center;">
                            <?=htmlspecialchars($category)?>
                        </span>
                    </a>
                </li>
            <?php $i++; endforeach; ?>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <?php $i = 0; foreach ($groupedFoods as $category => $items): ?>
                <div id="tab-<?=$i?>" class="tab-pane fade <?=($i==0?'show active':'')?> p-0">
                    <div class="row g-4">

                        <?php foreach ($items as $food): ?>
                            <div class="col-lg-6">
                                <div class="menu-item d-flex align-items-center">
                                    <?php
                                        $imageFile = !empty($food['image']) && file_exists(__DIR__ . '/../../images/uploads/' . $food['image'])
                                            ? 'images/uploads/' . $food['image']
                                            : 'images/uploads/default-food.png';
                                    ?>

                                    <img
                                        class="flex-shrink-0 img-fluid rounded-circle"
                                        src="<?= htmlspecialchars($imageFile, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($food['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        style="width:90px;height:90px;object-fit:cover"
                                    >


                                    <div class="w-100 d-flex flex-column text-start ps-4">
                                        <div class="d-flex justify-content-between border-bottom border-primary pb-2 mb-2">
                                            <h4><?=htmlspecialchars($food['name'])?></h4>
                                            <h4 class="text-primary">₦<?=number_format($food['price'],2)?></h4>
                                        </div>

                                        <form method="POST" action="<?=BASE_URL?>index.php?page=add_to_cart">
                                            <input type="hidden" name="food_id" value="<?=$food['id']?>">
                                            <div class="d-flex">
                                                <input type="number"
                                                       name="quantity"
                                                       value="1"
                                                       min="1"
                                                       class="form-control me-2"
                                                       style="width:80px">
                                                <button class="btn btn-primary btn-sm">
                                                    Add to Cart
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</div>

<?php include 'views/templates/footer.php'; ?>
