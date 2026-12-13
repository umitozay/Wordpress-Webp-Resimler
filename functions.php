/**
 * Yüklenen PNG ve JPG görsellerin küçük kopyalarını WebP olarak üretir.
 * Orijinal dosya kendi uzantısında kalır. GIF'e dokunulmaz.
 * Sunucu WebP desteklemiyorsa WordPress otomatik olarak eski biçimde devam eder.
 */
add_filter( 'image_editor_output_format', function ( $formats ) {
	$formats['image/png']  = 'image/webp';
	$formats['image/jpeg'] = 'image/webp';
	return $formats;
} );
