function validation()
{
	$('#alert_msg').show();
	var company = $('#company').val();
    var phone = $('#phone').val();
    var email = $('#email').val();
    var zip = $('#zip').val();
	
    //for name
	if(company == '')
	{
		$('#company').removeClass('correct');
		$('#company').addClass('error');
		$('#name-error').removeClass('indicator');
		$('#name-error').addClass('validator');
		return false;
	}
	else if(company != '')
	{
		$('#company').removeClass('error');
		$('#company').addClass('correct');
		$('#name-error').removeClass('validator');
		$('#name-error').addClass('indicator');
		return false;
	}

	//for phone
	if(phone == '')
	{
		$('#phone').removeClass('correct');
		$('#phone').addClass('error');
		$('#phone-error').removeClass('indicator');
		$('#phone-error').addClass('validator');
		return false;
	}
	else if(phone != '')
	{
		$('#phone').removeClass('error');
		$('#phone').addClass('correct');
		$('#phone-error').removeClass('validator');
		$('#phone-error').addClass('indicator');
		return false;
	}
	/*if(phone == '')
	{
		$('#phone').addClass('error');
		$('#phone-error').innerHTML('<span class="validator"> </span>');
		return false;
	}
	else if(phone != '')
	{
		$('#phone').addClass('correct');
		$('#phone-error').innerHTML('<span class="indicator"> </span>');
		return false;
	}

	else if(email == '')
	{
		version.style.border = "1px solid #ff0000";
		document.getElementById('version_error').innerHTML = "Please select version";
		return false;
	}
	else if(zip == '')
	{
		driven.style.border = "1px solid #ff0000";
		document.getElementById('driven_error').innerHTML = "Please select kilometers driven";
		return false;
	}
	else if(month.value == '')
	{
		month.style.border = "1px solid #ff0000";
		document.getElementById('month_error').innerHTML = "Please select month";
		return false;
	}
	else if(year.value == '')
	{
		year.style.border = "1px solid #ff0000";
		document.getElementById('year_error').innerHTML = "Please select year";
		return false;
	}
	else if(fuel.value == '')
	{
		fuel.style.border = "1px solid #ff0000";
		document.getElementById('fuel_error').innerHTML = "Please select fuel";
		return false;
	}
	else if(color.value == '')
	{
		color.style.border = "1px solid #ff0000";
		document.getElementById('color_error').innerHTML = "Please select color";
		return false;
	}
	else if(state.value == '')
	{
		state.style.border = "1px solid #ff0000";
		document.getElementById('state_error').innerHTML = "Please select state";
		return false;
	}
	else if(city.value == '')
	{
		city.style.border = "1px solid #ff0000";
		document.getElementById('city_error').innerHTML = "Please select city";
		return false;
	}
	else if(pincode.value == '')
	{
		pincode.style.border = "1px solid #ff0000";
		document.getElementById('pincode_error').innerHTML = "Please select pincode";
		return false;
	}
	else if(price.value == '')
	{
		price.style.border = "1px solid #ff0000";
		document.getElementById('price_error').innerHTML = "Please select price";
		return false;
	}
	else if(ins_type.value == '')
	{
		ins_type.style.border = "1px solid #ff0000";
		document.getElementById('ins_type_error').innerHTML = "Please select insurance type";
		return false;
	}
	else if(ins_validity.value == '')
	{
		ins_validity.style.border = "1px solid #ff0000";
		document.getElementById('ins_validity_error').innerHTML = "Please select insurance validity";
		return false;
	}
	else if(registration_no.value == '')
	{
		registration_no.style.border = "1px solid #ff0000";
		document.getElementById('registration_no_error').innerHTML = "Please enter registration no";
		return false;
	}
	else if(owner_name.value == '')
	{
		owner_name.style.border = "1px solid #ff0000";
		document.getElementById('owner_name_error').innerHTML = "Please enter owner name";
		return false;
	}
	else if(owner_email.value == '')
	{
		owner_email.style.border = "1px solid #ff0000";
		document.getElementById('owner_email_error').innerHTML = "Please enter owner email";
		return false;
	}
	else if(owner_phone.value == '')
	{
		owner_phone.style.border = "1px solid #ff0000";
		document.getElementById('owner_phone_error').innerHTML = "Please enter owner_phone";
		return false;
	}*/
}