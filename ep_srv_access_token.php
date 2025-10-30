<?php
    $input = file_get_contents('php://input');
    $object = json_decode($input);

	if ($object['client_id'] == '773000g' && $object['client_secret'] == 'wearetheworld') {
	    echo '{"access_token": "CnKAVqSqp6UBq3Ei17e1UIj2U39UuOQI1i9Db3QT","token_type": "Bearer"}';
	}
?>