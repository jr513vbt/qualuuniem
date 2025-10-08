<?php
    $is = 0;
    if(isset($_GET['id'])){
        $id = ((int)($_GET['id']));
    }

    if ($id < 1) {
        die("Lỗi không tìm thấy ID!.");
    }

    require_once('files/header.php');

    $data = get_product($id);
    $pro = $data['pro'];
    $cat = $data['cat'];
    if($pro == null){
        die("Không tìm thấy!.");
    }
    if($cat == null){
        die("Không tìm thấy cat!.");
    }
    $images = get_product_photos($pro['photos']);

    /*
    [src] => uploads/1681923034-757506.jpg
    [thumb] => uploads/1681923034-757506.jpg
    */

?>

      <!-- Page Title-->
      <div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="<?= BASE_URL ?>"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="<?= BASE_URL ?>/shop.php">Shop</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page"><?= $pro['name'] ?></li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0"> <?= $pro['name'] ?> </h1>
          </div>
        </div>
      </div>
      <div class="container">
        <!-- Gallery + details-->
        <div class="bg-light shadow-lg rounded-3 px-4 py-3 mb-5">
          <div class="px-lg-3">
            <div class="row">
              <!-- Product gallery-->
              <div class="col-lg-7 pe-lg-0 pt-lg-4">
                <div class="product-gallery">
                  <div class="product-gallery-preview order-sm-2">

                    <?php 
                        foreach ($images as $key => $img) { ?>
                            <div class="product-gallery-preview-item active" id="pro-<?= $key ?>"><img class="image-zoom" src="<?= $img->thumb ?>" data-zoom="<?= $img->src ?>" alt="Product image">
                                <div class="image-zoom-pane"></div>
                            </div>
                    <?php } ?>
                    
                  </div>
                  <div class="product-gallery-thumblist order-sm-1">
                  
                        <?php 
                        $active_class = 'active';
                        foreach ($images as $key => $img) { ?>    
                            <a class="product-gallery-thumblist-item <?= $active_class ?>" href="#pro-<?= $key ?>">
                                <img src="<?= $img->thumb ?>" alt="Product thumb">
                            </a>
                        <?php $active_class = "";
                        } ?>


  
                        <a class="product-gallery-thumblist-item video-item" target="_blank" href="https://www.youtube.com/watch?v=BVZqcI5gggc">
                        <div class="product-gallery-thumblist-item-text"><i class="ci-video"></i>Video</div>
                    </a></div>
                </div>
              </div>
              <!-- Product details-->
              <div class="col-lg-5 pt-4 pt-lg-0">
                <div class="product-details ms-auto pb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2"><a href="#reviews" data-scroll>
                      
                  </div>
                  <div class="mb-3"><span class="h3 fw-normal text-accent me-1"><?= $pro['price'] ?>.<small>00đ</small></span>
                    <del class="text-muted fs-lg me-3"><?= $pro['price']* 1.25 ?>.<small>00đ</small></del><span class="badge bg-danger badge-shadow align-middle mt-n2">Sale</span>
                  </div>
                  <form action="cart-process-add.php" class="mb-grid-gutter" method="post">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="mb-3">

                    </div>
                    <div class="mb-3 d-flex align-items-center">
                      <select name="quantity" class="form-select me-3" style="width: 5rem;">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                      </select>
                      <button action="cart-process-add.php" class="btn btn-primary btn-shadow d-block w-100" type="submit"><i class="ci-cart fs-lg me-2"></i>Add to Cart</button>
                    </div>
                  </form>
                  <!-- Product panels-->
                  <div class="accordion mb-4" id="productPanels">  
                    <div class="accordion-item">
                      <h3 class="accordion-header"><a class="accordion-button" href="#productInfo" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="productInfo"><i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i>Product info</a></h3>
                      <div class="accordion-collapse collapse show" id="productInfo" data-bs-parent="#productPanels">
                        <div class="accordion-body">
						
                          <?= str_replace(".", ".<div> </div>", $pro['description']) ?>							
							
                        </div>
                      </div>
                    </div>                  
                    <div class="accordion-item">
                      <h3 class="accordion-header"><a class="accordion-button collapsed" href="#shippingOptions" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="shippingOptions"><i class="ci-delivery text-muted lead align-middle mt-n1 me-2"></i>Shipping Options</a></h3>
                      <div class="accordion-collapse collapse" id="shippingOptions" data-bs-parent="#productPanels">
                        <div class="accordion-body fs-sm">
                          <div class="d-flex justify-content-between border-bottom pb-2">
                            <div>
                              <div>GHN Express</div>
                              <div>2 - 4 days</div>
                            </div>
                            <div>80000.00đ</div>
                          </div>
                          <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                              <div>Giaohangtietkiem</div>
                              <div>up to one week</div>
                            </div>
                            <div>30000.00đ</div>
                          </div>
                          <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                              <div>Viettel Post</div>
                              <div>5 - 7 days</div>
                            </div>
                            <div>50000.00đ</div>
                          </div>                          
                          <div class="d-flex justify-content-between pt-2">
                            <div>
                              <div>Local pickup from store</div>
                              <div>&mdash;</div>
                            </div>
                            <div>0.00đ</div>
                          </div>
                        </div>
                      </div>
                    </div>                    
                  </div>
                  <!-- Sharing-->
                  <label class="form-label d-inline-block align-middle my-2 me-3">Share:</label><a class="btn-share btn-twitter me-2 my-2" href="#"><i class="ci-twitter"></i>Twitter</a><a class="btn-share btn-instagram me-2 my-2" href="#"><i class="ci-instagram"></i>Instagram</a><a class="btn-share btn-facebook my-2" href="#"><i class="ci-facebook"></i>Facebook</a>
                </div>
              </div>
            </div>
          </div>
        </div>
		
          </div>
        </div>
      </div>

<script src="vendor/lightgallery.js/dist/js/lightgallery.min.js"></script>      
<?php
    require_once('files/footer.php');
?>
