<div class="row">
    <div class="col-md-12 col-sm-12 right-tenant-pane">
        <h3>Mortgage Calculator</h3>
        <p align="center">(Please Note: Amount does not include taxes or insurance)</p>
        <div id="calculator">
            <form id="homenote" role="form" class="well">
                <div class="form-group"><label for="purchasePrice">Purchase Price ($)</label><input type="text"
                        class="form-control" id="purchasePrice" value="200,000"></div>
                <div class="<label" for="downPayment">Down Payment<input type="text" class="form-control"
                        id="dpamount" value="20%"></div><label class="radio-inline"><input type="radio"
                        name="dptype" id="downpercentage" value="percentage" checked="">Percent (%)</label><label
                    class="radio-inline"><input type="radio" name="dptype" id="downlump" value="downlump">Dollars
                    ($)</label>
                <div class="extra-padding"></div>
                <div class="form-group"><label for="rate">Interest Rate (%)</label><input type="text"
                        class="form-control" id="rate" value="5.0"></div>
                <div class="form-group"><label for="rate">Term</label><input type="text" class="form-control"
                        id="term" value="30"></div><label class="radio-inline"><input type="radio"
                        name="termtype" id="years" value="years" checked="">Years</label><label
                    class="radio-inline"><input type="radio" name="termtype" id="months"
                        value="months">Months</label>
                <div class="alert alert-success" style="display:none;" id="results"></div>
                <div class="extra-padding"></div><button type="submit" class="btn btn-primary btn-block"
                    id="calchomenote">Calculate</button>
            </form>
        </div>
        <p align="center">
            <a href="https://1-800.lenoxproperty.com/page/mortgage-information" target="_blank">Click here for more mortgage
                information.</a>
        </p>
    </div>
</div>
