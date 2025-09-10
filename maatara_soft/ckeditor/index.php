<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex, nofollow">
	<title>Setting editor UI color</title>
	<script src="ckeditor.js"></script>
</head>

<body>

<textarea cols="80" class="myClassName" name="editor1" rows="10" ></textarea>

	<script>
		CKEDITOR.replaceALL( 'myClassName', {
			uiColor: '#CCEAEE'
		} );
	</script>
</body>

</html>tml>