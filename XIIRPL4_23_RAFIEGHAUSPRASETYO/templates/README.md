Template placement and placeholders

Put your .docx templates in this folder. Filenames used by the app (default mapping) are:

- template_surat_kematian.docx
- template_surat_sku.docx
- template_surat_sktm.docx
- template_surat_domisili.docx
- surat_template.docx (fallback)

Placeholders (use TemplateProcessor syntax, e.g. ${NAMA_PEMOHON})
- NAMA_PEMOHON
- NIK
- JENIS_SURAT
- KEPERLUAN
- ALAMAT
- TEMPAT_LAHIR
- TANGGAL_LAHIR
- PEKERJAAN
- AGAMA
- TANGGAL_PENGAJUAN

Installation / notes
- Install PhpWord via Composer in the project root:
  composer require phpoffice/phpword

- Ensure web server/PHP process can write to `uploads/surat/selesai/`.
- If your templates use different placeholder names, update the mapping in `admin/surat.php` (the $map array).
- Example placeholder usage in a document: "Nama Pemohon: ${NAMA_PEMOHON}".
