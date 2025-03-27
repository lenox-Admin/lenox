<div class="mortgage-container">
        <h3>Mortgage Calculator</h3>
        <p align="center">(Please Note: Amount does not include taxes or insurance)</p>
        <div id="calculator">
            <form id="homenote" role="form" class="">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group"><label for="purchasePrice">Purchase Price</label><input type="text"
                        class="form-control" id="purchasePrice" value="200,000"></div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group"><label for="rate">Interest Rate (%)</label><input type="text"
                        class="form-control" id="rate" value="5.0"></div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group"><label for="downPayment">Down Payment</label><input type="text" class="form-control"
                            id="dpamount" value="20%"></div><label class="radio-inline"><input type="radio"
                            name="dptype" id="downpercentage" value="percentage" checked="">Percent (%)</label><label
                        class="radio-inline"><input type="radio" name="dptype" id="downlump" value="downlump">Dollars
                        ($)</label>
                        <div class="extra-padding"></div>
                    </div>  
                    <div class="col-md-6 col-sm-12">
                        <div class="form-group"><label for="rate">Term</label><input type="text" class="form-control"
                            id="term" value="30"></div><label class="radio-inline"><input type="radio"
                            name="termtype" id="years" value="years" checked="">Years</label><label
                        class="radio-inline"><input type="radio" name="termtype" id="months"
                            value="months">Months</label>
                        <div class="alert alert-success" style="display:none;" id="results"></div>
                    </div>
                </div>
                
                
                
                
                <div class="extra-padding"></div><button type="submit" class="btn btn-primary btn-block btn-dark-blue mt-4"
                    id="calchomenote">Calculate</button>
                    <a href="https://1-800.lenoxproperty.com/page/mortgage-information" target="_blank" class="btn btn-primary btn-block btn-dark-blue"
                    >Click here for more mortgage
                information</a>
            </form>
        </div>
</div>
