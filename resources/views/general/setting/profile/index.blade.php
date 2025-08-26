@extends('layout.main')
<style>
    .h1 {
        text-align: center;
        font-size: 1.5rem;
        margin-bottom: 2rem;
    }

    .profile-pic-wrapper {
        width: 100%;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .pic-holder {
        text-align: center;
        position: relative;
        border-radius: 50%;
        width: 150px;
        height: 150px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
    }

    .pic-holder .pic {
        height: 100%;
        width: 100%;
        -o-object-fit: cover;
        object-fit: cover;
        -o-object-position: center;
        object-position: center;
    }

    .pic-holder .upload-file-block,
    .pic-holder .upload-loader {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(90, 92, 105, 0.7);
        color: #f8f9fc;
        font-size: 12px;
        font-weight: 600;
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .pic-holder .upload-file-block {
        cursor: pointer;
    }

    .uploadProfileInput {
        width: 0px;
        height: 0px;
        position: absolute;
    }

    .pic-holder:hover .upload-file-block,
    .uploadProfileInput:focus~.upload-file-block {
        opacity: 1;
    }

    .pic-holder.uploadInProgress .upload-file-block {
        display: none;
    }

    .pic-holder.uploadInProgress .upload-loader {
        opacity: 1;
    }

    /* Snackbar css */
    .snackbar {
        visibility: hidden;
        min-width: 250px;
        background-color: #333;
        color: #fff;
        text-align: center;
        border-radius: 2px;
        padding: 16px;
        position: fixed;
        z-index: 1;
        left: 50%;
        bottom: 30px;
        font-size: 14px;
        transform: translateX(-50%);
    }

    .snackbar.show {
        visibility: visible;
        -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
        animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    @-webkit-keyframes fadein {
        from {
            bottom: 0;
            opacity: 0;
        }

        to {
            bottom: 30px;
            opacity: 1;
        }
    }

    @keyframes fadein {
        from {
            bottom: 0;
            opacity: 0;
        }

        to {
            bottom: 30px;
            opacity: 1;
        }
    }

    @-webkit-keyframes fadeout {
        from {
            bottom: 30px;
            opacity: 1;
        }

        to {
            bottom: 0;
            opacity: 0;
        }
    }

    @keyframes fadeout {
        from {
            bottom: 30px;
            opacity: 1;
        }

        to {
            bottom: 0;
            opacity: 0;
        }
    }
</style>
@section('content')
    <div class="card">
        <div class="card-header" style="background-color: #48A7BA;">
            <h1 class="text-white my-auto">Edit Informasi Dasar</h1>
        </div>
        <form action="{{ url()->current() }}" method="POST" id="profile-form" enctype="multipart/form-data" >
            @csrf
            <div class="card-body">
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'wrapper' => ['col-md-4', 'col-md-8'],
                    'type' => 'hidden',
                    'noLabel' => true,
                ])
                @endcomponent
                <div class="row">
                    <div class="col-2">
                        <div class="profile-pic-wrapper">
                            <div class="pic-holder">
                                <!-- uploaded pic shown here -->
                                <img id="profilePic" class="pic"
                                    src="{{ $model->link_gambar ? url('img/profile/'. $model->link_gambar) : url('demo39/assets/media/avatars/blank.png') }}">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'link_gambar',
                                    'type' => 'file',
                                    'class' => 'uploadProfileInput opacity-0',
                                    'id' => 'newProfilePhoto',
                                    'noLabel' => true,
                                ])
                                @endcomponent
                                {{-- <Input class="uploadProfileInput" type="file" name="profile_pic" id="newProfilePhoto" accept="image/*" style="opacity: 0;" /> --}}
                                <label for="newProfilePhoto" class="upload-file-block">
                                    <div class="text-center">
                                        <div class="mb-2">
                                            <i class="fa fa-camera fa-2x"></i>
                                        </div>
                                        <div class="text-uppercase">
                                            Update <br /> Profile Photo
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-10">
                        <div class="col-5 mb-3" hidden>
                            @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'id',
                                'type' => 'number',
                            ])
                            @endcomponent
                        </div>
                        <div class="row">
                            <div class="col-2 mb-3">
                                <label class="required form-label">Nama Lengkap</label>
                            </div>
                            <div class="col-5 mb-3">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'nama_depan',
                                    'type' => 'text',
                                    'noLabel' => true,
                                    'required' => true,
                                ])
                                @endcomponent
                            </div>
                            <div class="col-5 mb-3">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'nama_belakang',
                                    'type' => 'text',
                                    'noLabel' => true,
                                    'required' => true,
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.select2', [
                                    'model' => $model,
                                    'attr' => 'negara',
                                    'id' =>'negara',
                                    'relation' => '',
                                    'value' => $model->negara,
                                    'wrapper' => ['col-md-4', 'col-md-8'],
                                    'data' => [
                                        [
                                            'value'=> 'Indonesia',
                                            'name' => 'Indonesia',
                                        ],
                                        [
                                            'value'=> 'Hongkong',
                                            'name' => 'Hongkong',
                                        ]
                                    ],
                                    'label' => 'Negara',
                                    'required' => true,
                                    'placeholder' =>'Pilih Negara'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.select2', [
                                    'model' => $model,
                                    'attr' => 'provinsi',
                                    'id' => 'provensi',
                                    'relation' => '',
                                    'value' => $model->provinsi,
                                    'wrapper' => ['col-md-4', 'col-md-8'],
                                    'data' => [
                                        [
                                            'value'=> 'Jawa Timur',
                                            'name' => 'Jawa Timur',
                                        ],
                                        [
                                            'value'=> 'Jawa Barat',
                                            'name' => 'Jawa Barat',
                                        ]
                                    ],
                                    'label' => 'Provinsi',
                                    'required' => true,
                                    'placeholder' =>'Pilih Provinsi'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.select2', [
                                    'model' => $model,
                                    'id' => 'kota',
                                    'attr' => 'kota',
                                    'value' => $model->kota,
                                    'relation' => '',
                                    'wrapper' => ['col-md-4', 'col-md-8'],
                                    'data' => [
                                        [
                                            'value'=> 'Surabaya',
                                            'name' => 'Surabaya',
                                        ],
                                        [
                                            'value'=> 'Bandung',
                                            'name' => 'Bandung',
                                        ]
                                    ],
                                    'label' => 'Kota',
                                    'required' => true,
                                    'placeholder' =>'Pilih Kota'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.textarea', [
                                    'model' => $model,
                                    'attr' => 'alamat',
                                    'id' => 'alamat',
                                    'label' => 'Alamat',
                                    'required' => false,
                                    'placeholder' =>'Masukkan Alamat'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.select2', [
                                    'model' => $model,
                                    'attr' => 'kota_domisili',
                                    'id' => 'kota_domisili',
                                    'relation' => '',
                                    'value' => $model->kota_domisili,
                                    'wrapper' => ['col-md-4', 'col-md-8'],
                                    'data' => [
                                        [
                                            'value'=> 'Surabaya',
                                            'name' => 'Surabaya',
                                        ],
                                        [
                                            'value'=> 'Bandung',
                                            'name' => 'Bandung',
                                        ]
                                    ],
                                    'label' => 'Kota Domisili',
                                    'required' => true,
                                    'placeholder' =>'Pilih Domisili'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.textarea', [
                                    'model' => $model,
                                    'attr' => 'alamat_domisili',
                                    'id' => 'alamat_domisili',
                                    'label' => 'Alamat Domisili',
                                    'required' => false,
                                    'placeholder' =>'Masukkan Alamat Domisili'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'required' => false,
                                    'type' => 'date',
                                    'id' => 'date',
                                    'attr' => 'tanggal_lahir',
                                    'label' => 'tanggal_lahir',
                                    'placeholder' =>'Masukkan Tanggal'
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.radio', [
                                    'model' => $model,
                                    'attr' =>  'jenis_kelamin',
                                    'required' => true,
                                    // 'wrapper' => ['col-md-8 offset-md-4'],
                                    'options' => [
                                        'Laki - Laki'=>  'Laki - Laki', 
                                        'Perempuan' => 'Perempuan' 
                                    ]
                                    
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'email',
                                    'type' => 'email',
                                    'label' => 'Email',
                                    'required' => true,
                                    
                                ])
                                @endcomponent
                            </div>
                            </div>
                            <div class="col-12">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'no_ktp',
                                    'type' => 'number',
                                    'label' => 'No KTP',
                                    'required' => true,
                                    
                                ])
                                @endcomponent
                            </div>
                            <div class="col-12">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'no_hp',
                                    'type' => 'number',
                                    'label' => 'No Handphone',
                                    'required' => true,
                                    
                                ])
                                @endcomponent
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.button', [
                            'text' => 'Save',
                            'class' => 'btn-success',
                            'type' => 'submit',
                            'id' => 'btn-submit'
                        ])
                        @endcomponent
                    </div>
                </div>
        </form>
    </div>
@endsection
@push('js')
    <script>
        document.addEventListener("change", function(event) {
            if (event.target.classList.contains("uploadProfileInput")) {
                var triggerInput = event.target;
                var currentImg = triggerInput.closest(".pic-holder").querySelector(".pic")
                    .src;
                var holder = triggerInput.closest(".pic-holder");
                var wrapper = triggerInput.closest(".profile-pic-wrapper");

                var alerts = wrapper.querySelectorAll('[role="alert"]');
                alerts.forEach(function(alert) {
                    alert.remove();
                });

                triggerInput.blur();
                var files = triggerInput.files || [];
                if (!files.length || !window.FileReader) {
                    return;
                }

                if (/^image/.test(files[0].type)) {
                    var reader = new FileReader();
                    reader.readAsDataURL(files[0]);

                    reader.onloadend = function() {
                        holder.classList.add("uploadInProgress");
                        holder.querySelector(".pic").src = this.result;

                        var loader = document.createElement("div");
                        loader.classList.add("upload-loader");
                        loader.innerHTML =
                            '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>';
                        // holder.appendChild(loader);

                        // setTimeout(function() {
                        //     holder.classList.remove("uploadInProgress");
                        //     loader.remove();

                            // var random = Math.random();
                            // if (random < 0.9) {
                            //     wrapper.innerHTML +=
                            //         '<div class="snackbar show" role="alert"><i class="fa fa-check-circle text-success"></i> Profile image updated successfully</div>';
                            //     triggerInput.value = "";
                            //     setTimeout(function() {
                            //         wrapper.querySelector('[role="alert"]').remove();
                            //     }, 3000);
                            // } else {
                            //     holder.querySelector(".pic").src = currentImg;
                            //     wrapper.innerHTML +=
                            //         '<div class="snackbar show" role="alert"><i class="fa fa-times-circle text-danger"></i> There is an error while uploading! Please try again later.</div>';
                            //     triggerInput.value = "";
                            //     setTimeout(function() {
                            //         wrapper.querySelector('[role="alert"]').remove();
                            //     }, 3000);
                            // }
                        // }, 1500);
                    };
                } else {
                    wrapper.innerHTML +=
                        '<div class="alert alert-danger d-inline-block p-2 small" role="alert">Please choose a valid image.</div>';
                    setTimeout(function() {
                        var invalidAlert = wrapper.querySelector('[role="alert"]');
                        if (invalidAlert) {
                            invalidAlert.remove();
                        }
                    }, 3000);
                }
            }
        });
    </script>
@endpush
