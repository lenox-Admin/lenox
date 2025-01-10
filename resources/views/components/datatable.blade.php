<div class="main-content">
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table id="{{ $tableId }}" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>PHOTOS</th>
                            <th>NAME</th>
                            <th>ADDRESS</th>
                            <th>PRICE</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ads as $ad)                
                            <tr>
                                <td>
                                    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                        <img src="{{ media_url($ad->feature_img) }}" class="thumb-listing-table w-100" alt="">
                                    </a>
                                </td>
                                <td>
                                    <p class="text-muted">
                                        {{ $ad->title }}
                                    </p>
                                </td>
                                <td>
                                    <p class="text-muted">
                                        {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }} {{ $ad->new_city }}, {{ $ad->new_state }}
                                    </p>
                                </td>
                                <td>
                                    <p class="text-muted">
                                        {{ $ad->status }}
                                    </p>
                                </td>
                                <td>
                                    @if($ad->price != 0)
                                        ${{ number_format($ad->price) }}
                                    @elseif($ad->sqft_price)
                                        ${{ number_format($ad->sqft_price) }}/SQFT
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

