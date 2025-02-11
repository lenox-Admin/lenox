Name : {{ $data['name'] }} <br />
Email : {{ $data['email'] }} <br />
@if (!empty($data['phone_number']))
    Phone Number : {{ $data['phone_number'] }} <br />
@endif
@if (!empty($data['question']))
    Phone Number : {{ $data['question'] }} <br />
@endif
Message : {!!  $data['message'] !!}<br />