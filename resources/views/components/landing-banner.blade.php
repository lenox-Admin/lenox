<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <h1 class="top">The Future of <span class="blue-text font-gendy">Real</span><span
                        class="font-gendy">Estate</span> is <span class="red-text">Here</span></h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-12 col-xs-12">
                <h2>Advertise all types of Real Estate for FREE!</h2>
                <form class="form-inline" action="<?php echo e(route('listing')); ?>" method="get">
                    <div class="select-option">
                        <select class="form-control" name="category" id="main-category">
                            <option value="">For Sale</option>
                            <option value="">Property Type</option>
                            <option name="residential_rental" id="category_residential" value="residential_rental">
                                Residential Properties for Rent</option>
                            <option name="residential_sale" id="category_residential_sale" value="residential_sale">
                                Residential Properties for Sale</option>
                            <option name="commercial_rental" id="category_commercial" value="commercial_rental">
                                Commercial Properties for Rent</option>
                            <option name="commercial_sale" id="category_commercial_sale" value="commercial_sale">
                                Commercial Properties for Sale</option>
                            <option name="land_sale" id="category_land_sale" value="land_sale">Land for Sale</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" id="searchTerms" class="form-control" name="q"
                            value="<?php echo e(request('q')); ?>" placeholder="Address, City or Zip" />
                        <input class="search-icon" type="image" src="<?php echo e(asset('assets/img/search.svg')); ?>" alt="Search Icon" />
                    </div>
                </form>
            </div>
            <div class="col-md-8 col-sm-12 col-xs-12">
                <div><img class="w-100" src="<?php echo e(asset('assets/img/landing-banner-right.png')); ?>" alt="The Future of RealEstate is Here" /></div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\1-800\resources\views/components/landing-banner.blade.php ENDPATH**/ ?>
