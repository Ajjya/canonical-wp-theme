<?php
$ln = get_option('linkedin_link');

$contacts1 = get_post_meta( 807 );


?>
<div class="contact_us_info">
	<div class="contact_us_info_card infocard1">
		<strong>Head Office</strong>
		<div class="contact_address">
			<?php echo $contacts1['address'][0];?>
		</div>
		<div class="contact_phone">
			<?php if($contacts1['phone1'][0]){ ?>
				<strong>Phone</strong> <a href="tel:<?php echo preg_replace('/\s+/', '', $contacts1['phone1'][0]); ?>"><?php echo $contacts1['phone1'][0];?></a>
			<br>
			<?php }
			if($contacts1['phone2'][0]){ ?>
				<strong>Phone</strong> <a href="tel:<?php echo preg_replace('/\s+/', '', $contacts1['phone2'][0]); ?>"><?php echo $contacts1['phone1'][0];?></a>
			<?php } ?>
		</div>
		<div class="contact_email">
			<strong>Email</strong> <a href="mailto:<?php echo $contacts1['email'][0];?>"><?php echo $contacts1['email'][0];?></a>
		</div>
		<div class="contact_social">
			<a class="contact_ln" target="_blank" href="<?php echo $ln;?>"></a>
		</div>
	</div>

</div>
