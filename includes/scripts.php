    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

    <!-- InputMask -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/inputmask/jquery.inputmask.min.js"></script>
    <script>
        $(function () {
            
            //Datemask dd/mm/yyyy
            $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
            //Datemask2 mm/dd/yyyy
            $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
            //Money Euro
            $('[data-mask]').inputmask()

        });
    </script>

    <!-- DataTables  & Plugins -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jszip/jszip.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <!-- AdminLTE App -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/js/adminlte.min.js"></script>

    <!-- Bootstrap Switch -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

    <!-- PAGE PLUGINS -->
    <!-- jQuery Mapael -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/raphael/raphael.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery-mapael/jquery.mapael.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery-mapael/maps/usa_states.min.js"></script>
    <!-- ChartJS -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/chart.js/Chart.min.js"></script>

    <!-- bs-custom-file-input -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

    <script src="JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

    <!-- Page specific script -->
    <script>
        $(function() {
            bsCustomFileInput.init();
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- Toastr -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/toastr/toastr.min.js"></script>
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            $('.swalDefaultSuccess').click(function() {
                Toast.fire({
                    icon: 'success',
                    title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.swalDefaultInfo').click(function() {
                Toast.fire({
                    icon: 'info',
                    title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.swalDefaultError').click(function() {
                Toast.fire({
                    icon: 'error',
                    title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.swalDefaultWarning').click(function() {
                Toast.fire({
                    icon: 'warning',
                    title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.swalDefaultQuestion').click(function() {
                Toast.fire({
                    icon: 'question',
                    title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });

            $('.toastrDefaultSuccess').click(function() {
                toastr.success('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
            });
            $('.toastrDefaultInfo').click(function() {
                toastr.info('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
            });
            $('.toastrDefaultError').click(function() {
                toastr.error('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
            });
            $('.toastrDefaultWarning').click(function() {
                toastr.warning('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
            });

            $('.toastsDefaultDefault').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultTopLeft').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    position: 'topLeft',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultBottomRight').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    position: 'bottomRight',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultBottomLeft').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    position: 'bottomLeft',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultAutohide').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    autohide: true,
                    delay: 750,
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultNotFixed').click(function() {
                $(document).Toasts('create', {
                    title: 'Toast Title',
                    fixed: false,
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultFull').click(function() {
                $(document).Toasts('create', {
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    icon: 'fas fa-envelope fa-lg',
                })
            });
            $('.toastsDefaultFullImage').click(function() {
                $(document).Toasts('create', {
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    image: '../../dist/img/user3-128x128.jpg',
                    imageAlt: 'User Picture',
                })
            });
            $('.toastsDefaultSuccess').click(function() {
                $(document).Toasts('create', {
                    class: 'bg-success',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultInfo').click(function() {
                $(document).Toasts('create', {
                    class: 'bg-info',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultWarning').click(function() {
                $(document).Toasts('create', {
                    class: 'bg-warning',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultDanger').click(function() {
                $(document).Toasts('create', {
                    class: 'bg-danger',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
            $('.toastsDefaultMaroon').click(function() {
                $(document).Toasts('create', {
                    class: 'bg-maroon',
                    title: 'Toast Title',
                    subtitle: 'Subtitle',
                    body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
                })
            });
        });
    </script>

    <!-- Select2 -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/select2/js/select2.full.min.js"></script>
    <script>
        $(function() {
            //Initialize Select2 Elements
            
            $('.select2').select2({
                //placeholder: "Choose One",
            })

            //Initialize Select2 Elements
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

        })
    </script>

    <!--- clear form select2---->                        
    <script>
        $("select").closest("form").on("reset",function(ev){
            var targetJQForm = $(ev.target);
            setTimeout((function(){
                this.find("select").trigger("change");
            }).bind(targetJQForm),0);
        });
    </script>

    <!-- tinggi header modal -->
    <style>
        .modal-header {
            padding: 0.3rem;
        }
        .modal-footer {
            height: 50px;
        }
    </style>

    <!-- style select2 dark mode -->
    <style>
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color:white;
            line-height: 31px !important;    
            padding-left: 0%;
            font-size: medium;
        }
        .select2-container .select2-selection--single {
            height: 36px !important;
            background-color:#343a40;
            border-color:#6c757d;
        }
        .select2-selection__arrow {
            height: 30px !important;      
        }
    </style>

    <!-- Summernote -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/summernote/summernote-bs4.min.js"></script>
    <script type="text/javascript">
        $(function() {
            $('.summernote').summernote({
                //height: 200,
                spellCheck: false,
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>
    
    <!-- Ekko Lightbox -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- new datetime -->
    <script src="Library/popper/popper.min.js" integrity="sha256-BRqBN7dYgABqtY9Hd4ynE+1slnEw+roEPFzQ7TRRfcg=" crossorigin="anonymous"></script>
    <script src="Library/tempus-dominus/tempus-dominus.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="Library\tempus-dominus/tempus-dominus.min.css" crossorigin="anonymous">
    
    
    <!-- Page specific script -->
    <script>
        $(function () {
            $(document).on('click', '[data-toggle="lightbox"]', function(event) {
            event.preventDefault();
            $(this).ekkoLightbox({
                alwaysShowClose: true
            });
            });

            $('.filter-container').filterizr({gutterPixels: 3});
            $('.btn[data-filter]').on('click', function() {
            $('.btn[data-filter]').removeClass('active');
            $(this).addClass('active');
            });
        })
    </script>
    
    
    <!-- light moide dark mnode -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const body = document.body;
            const themeToggle = document.getElementById("theme-toggle");
            const themeIcon = document.getElementById("theme-icon");
            const navbar = document.querySelector(".main-header.navbar");

            // Fungsi untuk memperbarui tema
            function updateTheme() {
                //if (localStorage.getItem("dark-mode") === "enabled") {
                if (localStorage.getItem("dark-mode") !== "disabled") {
                    body.classList.add("dark-mode");
                    if (navbar) {
                        navbar.classList.remove("navbar-light", "bg-light");
                        navbar.classList.add("navbar-dark", "bg-dark");
                    }
                    themeIcon.classList.replace("fa-moon", "fa-sun");
                    themeToggle.innerHTML = '<i class="fas fa-sun text-white"></i> <span style="color: white;"></span>';
                } else {
                    body.classList.remove("dark-mode");
                    if (navbar) {
                        navbar.classList.remove("navbar-dark", "bg-dark");
                        navbar.classList.add("navbar-light", "bg-light");
                    }
                    themeIcon.classList.replace("fa-sun", "fa-moon");
                    themeToggle.innerHTML = '<i class="fas fa-moon"></i> <span></span>';
                }
            }

            // Jalankan saat halaman pertama kali dimuat
            updateTheme();

            // Event listener untuk toggle mode
            themeToggle.addEventListener("click", function() {
                if (body.classList.contains("dark-mode")) {
                    localStorage.setItem("dark-mode", "disabled");
                } else {
                    localStorage.setItem("dark-mode", "enabled");
                }
                updateTheme(); // Perbarui tampilan tombol setelah perubahan
            });
        });
    </script>
    
    <!-- Impersoinete -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#companySelector').change(function() {
                let company = $('#companySelector').val();

                if (company == "VUB") {
                    window.location.href = "halaman_vub.html"; // Ganti dengan URL sesuai kebutuhan
                } else if (company == "VRJ") {
                    window.location.href = "halaman_vrjo.html"; // Ganti dengan URL sesuai kebutuhan
                }
            });
        });
    </script>
    
    
    <script>
        // Tunggu sampai halaman selesai dimuat
        window.addEventListener("load", function() {
            // Sembunyikan overlay
            document.getElementById("loadingOverlay").style.display = "none";
            // Tampilkan konten utama (opsional)
            document.getElementById("mainContent").style.display = "block";
        });
    </script>
    
    
     <!-- tooltips -->
    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    
    
    <!--- STICKY NOTE -->
    <style>
        body {
            margin: 0;
            background: #f0f0f0;
            font-family: Arial, sans-serif;
        }

        .note {
            width: 200px;
            height: 200px;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            position: absolute;
            overflow: hidden;
        }

        .note textarea {
            width: 100%;
            height: 100%;
            border: none;
            background: transparent;
            resize: none;
            outline: none;
            font-size: 14px;
        }

        .add-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            background: #ff9800;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const colors = ["#fff8a6", "#a6ffbd", "#a6e1ff", "#fca6ff", "#ffd1a6"];
            let notesData = JSON.parse(localStorage.getItem("stickyNotes") || "[]");

            function createNote(id, content = "", x = null, y = null, color = null) {
                const note = document.createElement("div");
                note.className = "note";
                note.style.backgroundColor = color || colors[Math.floor(Math.random() * colors.length)];
                note.style.position = "absolute";
                note.style.width = "200px";
                note.style.height = "200px";

                // Kalau null, hitung posisi pojok kanan bawah atas note terakhir
                if (x === null || y === null) {
                    const padding = 20;
                    const noteWidth = 200;
                    const noteHeight = 200;

                    const existingNotes = document.querySelectorAll(".note");
                    if (existingNotes.length > 0) {
                        // Cari nilai X terbesar (kolom paling kanan)
                        const maxX = Math.max(...[...existingNotes].map(nn => parseInt(nn.style.left)));

                        // Ambil semua note di kolom paling kanan
                        const rightColNotes = [...existingNotes].filter(n => parseInt(n.style.left) === maxX);

                        // Cari note yang Y-nya paling kecil (paling atas)
                        const minY = Math.min(...rightColNotes.map(n => parseInt(n.style.top)));

                        // Posisi note baru: di atas note paling atas
                        x = maxX;
                        y = minY - noteHeight - 10;

                        // Kalau sudah mentok atas, bikin kolom baru di kiri
                        if (y < padding) {
                            x = maxX - (noteWidth + 10);
                            y = window.innerHeight - noteHeight - padding;
                        }
                    } else {
                        // Pertama kali: pojok kanan bawah
                        x = window.innerWidth - noteWidth - padding;
                        y = window.innerHeight - noteHeight - padding;
                    }
                }

                note.style.left = x + "px";
                note.style.top = y + "px";

                // Header drag
                const header = document.createElement("div");
                header.style.height = "25px";
                header.style.cursor = "move";
                header.style.background = "rgba(0,0,0,0.1)";
                header.style.position = "absolute";
                header.style.top = "0";
                header.style.left = "0";
                header.style.right = "0";
                note.appendChild(header);

                // Tombol hapus
                const deleteBtn = document.createElement("button");
                deleteBtn.innerHTML = "×";
                deleteBtn.style.position = "absolute";
                deleteBtn.style.top = "3px";
                deleteBtn.style.right = "3px";
                deleteBtn.style.background = "rgba(0,0,0,0.3)";
                deleteBtn.style.color = "white";
                deleteBtn.style.border = "none";
                deleteBtn.style.borderRadius = "50%";
                deleteBtn.style.width = "18px";
                deleteBtn.style.height = "18px";
                deleteBtn.style.cursor = "pointer";
                deleteBtn.style.fontSize = "12px";
                deleteBtn.addEventListener("click", () => {
                    note.remove();
                    saveNotes();
                });
                header.appendChild(deleteBtn);

                // Textarea
                const textarea = document.createElement("textarea");
                textarea.style.marginTop = "25px";
                textarea.style.width = "100%";
                textarea.style.height = "calc(100% - 25px)";
                textarea.value = content;
                note.appendChild(textarea);

                // Drag handling
                let isDragging = false,
                    offsetX, offsetY;
                header.addEventListener("mousedown", (e) => {
                    isDragging = true;
                    offsetX = e.clientX - note.offsetLeft;
                    offsetY = e.clientY - note.offsetTop;
                    e.preventDefault();
                });

                document.addEventListener("mousemove", (e) => {
                    if (isDragging) {
                        note.style.left = (e.clientX - offsetX) + "px";
                        note.style.top = (e.clientY - offsetY) + "px";
                    }
                });

                document.addEventListener("mouseup", () => {
                    if (isDragging) {
                        isDragging = false;
                        saveNotes();
                    }
                });

                textarea.addEventListener("input", saveNotes);

                note.dataset.id = id;
                document.body.appendChild(note);
            }

            function saveNotes() {
                const notes = [...document.querySelectorAll(".note")].map(note => ({
                    id: note.dataset.id,
                    content: note.querySelector("textarea").value,
                    x: parseInt(note.style.left),
                    y: parseInt(note.style.top),
                    color: note.style.backgroundColor
                }));
                localStorage.setItem("stickyNotes", JSON.stringify(notes));
            }

            window.addStickyNote = function() {
                const id = Date.now();
                createNote(id);
                saveNotes();
            };

            // Load note lama
            notesData.forEach(n => createNote(n.id, n.content, n.x, n.y, n.color));
        });
    </script>