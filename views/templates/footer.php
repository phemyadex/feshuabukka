<div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
						<div class="footer-item">
							<h4 class="mb-4">Contact Us</h4>
							<div class="d-flex flex-column align-items-start">
								<p>
								<i class="fa fa-map-marker-alt text-primary me-2">
								</i>37 Akowonjo Road, Egbeda Lagos.<br>
</p>
                                <p><i class="fa fa-phone-alt text-primary me-2"></i> +234 907 725 5259
</p>
								<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; +234 704 409 3630</p>
								<p><br>
</p>
								<p><i class="fas fa-envelope text-primary me-2">
								</i>info@feshuabukka.com</p>
								<p><a href="index.html">
								<img border="0" src="https://bukka.amalgamated-us.com/img/f1.png" width="44" height="43">
                                <img border="0" src="https://bukka.amalgamated-us.com/img/T1.png" width="41" height="41">
                                <img border="0" src="https://bukka.amalgamated-us.com/img/I1.png" width="37" height="41">
                                <img border="0" src="https://bukka.amalgamated-us.com/img/w2.png" width="44" height="43"></a></p>
							</div></div></div>
					<div class="col-lg-3 col-md-6">
						<div class="footer-item">
							<h4 class="mb-4">&nbsp;</h4>
							<div class="row g-2">
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-01.jpg" class="img-fluid rounded-circle border border-primary p-2" alt="">
								</div>
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-02.jpg" class="img-fluid rounded-circle border border-primary p-2" alt="">
								</div>
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-03.jpg" class="img-fluid rounded-circle border border-primary p-2" alt="">
								</div>
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-04.jpg" class="img-fluid rounded-circle border border-primary p-2" alt="">
								</div>
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-05.jpg" class="img-fluid rounded-circle border border-primary p-2" alt="">
								</div>
								<div class="col-4">
									<img src="https://bukka.amalgamated-us.com/img/menu-06.jpg" class="img-fluid rounded-circle border border-primary p-2" alt=""> 
								</div></div></div></div>
                </div>
            </div>
        </div>
        <!-- Footer End -->


        <!-- Copyright Start -->
        <div class="container-fluid copyright bg-dark py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>Feshua Bukka</a>, All right reserved.</span>
                    </div>
                    <div class="col-md-6 my-auto text-center text-md-end text-white">
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function updateCartCount() {
    try {
        const res = await fetch('<?= BASE_URL ?>index.php?page=cart_count');
        const data = await res.json();

        const badge = document.getElementById('cart-count');

        if (!badge) return;

        if (data.count > 0) {
            badge.textContent = data.count;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    } catch (e) {
        console.error('Cart count update failed', e);
    }
}
</script>

</body>
</html>
