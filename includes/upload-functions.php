<?php

function validate_uploaded_file(
    array $file,
    array $allowed_mimes,
    int $max_size = MAX_UPLOAD_SIZE
): array {

    if (
        !isset($file['error'])
        ||
        !isset($file['tmp_name'])
    ) {

        throw new RuntimeException(
            'Invalid upload.'
        );
    }


    if (
        $file['error']
        !== UPLOAD_ERR_OK
    ) {

        throw new RuntimeException(
            'File upload failed.'
        );
    }


    if (
        $file['size']
        <= 0
        ||
        $file['size']
        > $max_size
    ) {

        throw new RuntimeException(
            'Invalid file size.'
        );
    }


    if (
        !is_uploaded_file(
            $file['tmp_name']
        )
    ) {

        throw new RuntimeException(
            'Invalid uploaded file.'
        );
    }


    /*
     * Check actual MIME type.
     */

    $finfo =
        new finfo(
            FILEINFO_MIME_TYPE
        );


    $mime =
        $finfo->file(
            $file['tmp_name']
        );


    if (
        !in_array(
            $mime,
            $allowed_mimes,
            true
        )
    ) {

        throw new RuntimeException(
            'File type is not allowed.'
        );
    }


    /*
     * Generate our own filename.
     */

    $extension_map = [

        'image/jpeg' => 'jpg',

        'image/png' => 'png',

        'application/pdf' => 'pdf',

        'application/msword' => 'doc',

        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            => 'docx'

    ];


    if (
        !isset(
            $extension_map[$mime]
        )
    ) {

        throw new RuntimeException(
            'Unsupported file type.'
        );
    }


    $extension =
        $extension_map[$mime];


    $filename =
        bin2hex(
            random_bytes(16)
        )
        . '.'
        . $extension;


    return [

        'filename' =>
            $filename,

        'mime' =>
            $mime,

        'size' =>
            $file['size']

    ];
}