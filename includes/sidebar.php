        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a class="brand-link">
                <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogoBulat.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3 bg-white" style="opacity: .9">
                <span class="brand-text font-weight-light">PT. Victory Utama Karya</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block"><?php echo ucwords($UserName); ?></a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <?php
                        // Menu Configuration Array
                        $menuItems = [
                            [
                                'title' => 'Sticky Note',
                                'icon' => 'fas fa-sticky-note',
                                'href' => 'javascript:void(0);',
                                'onclick' => 'addStickyNote()',
                                'permission' => null
                            ],
                            [
                                'title' => 'Dashboard',
                                'icon' => 'fas fa-home',
                                'href' => '?page=dashboard',
                                'chinese' => '仪表板',
                                'permission' => null
                            ],
                            [
                                'title' => 'My Task',
                                'icon' => 'fas fa-thumbtack',
                                'icon_color' => 'text-warning',
                                'href' => '?page=f001',
                                'permission' => null
                            ],
                            [
                                'title' => 'Master Data',
                                'icon' => 'fas fa-database',
                                'chinese' => '主要的数据',
                                'children' => [
                                    [
                                        'title' => 'General',
                                        'icon' => 'fas fa-database',
                                        'icon_color' => 'text-info',
                                        'chinese' => '一般的',
                                        'children' => [
                                            [
                                                'title' => 'User',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=a000',
                                                'chinese' => '用户',
                                                'permission' => '1_y'
                                            ],
                                            [
                                                'title' => 'Division',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=a005',
                                                'chinese' => '部门',
                                                'permission' => '177_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Project',
                                        'icon' => 'fas fa-database',
                                        'icon_color' => 'text-success',
                                        'chinese' => '项目',
                                        'children' => [
                                            [
                                                'title' => 'Setting',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'chinese' => '设置',
                                                'children' => [
                                                    [
                                                        'title' => 'Chart Of Account',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=b000',
                                                        'chinese' => '预算账目',
                                                        'permission' => '2_y'
                                                    ],
                                                    [
                                                        'title' => 'Type Of Documents',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=b100',
                                                        'chinese' => '文档',
                                                        'permission' => '4_y'
                                                    ],
                                                    [
                                                        'title' => 'Terms&Cond',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=b300',
                                                        'chinese' => '规则与条例',
                                                        'permission' => '19_y'
                                                    ]
                                                ]
                                            ],
                                            [
                                                'title' => 'Preliminaries',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'chinese' => '初步的',
                                                'children' => [
                                                    [
                                                        'title' => 'Expenses',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=b200',
                                                        'chinese' => '支出',
                                                        'permission' => '15_y'
                                                    ]
                                                ]
                                            ],
                                            [
                                                'title' => 'Materials',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'chinese' => '材料',
                                                'children' => [
                                                    [
                                                        'title' => 'Master Merek',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=e000',
                                                        'chinese' => '品牌',
                                                        'permission' => '8_y'
                                                    ],
                                                    [
                                                        'title' => 'Master Barang',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=d000',
                                                        'chinese' => '商品',
                                                        'permission' => '7_y'
                                                    ],
                                                    [
                                                        'title' => 'Master Vendors',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=e100',
                                                        'chinese' => '提供者',
                                                        'permission' => '14_y'
                                                    ]
                                                ]
                                            ],
                                            [
                                                'title' => 'Upah',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'chinese' => '工资',
                                                'children' => [
                                                    [
                                                        'title' => 'Tukang',
                                                        'icon' => 'far fa-dot-circle',
                                                        'icon_color' => 'text-success',
                                                        'href' => '?page=g100',
                                                        'chinese' => '工人',
                                                        'permission' => '18_y'
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Finance',
                                        'icon' => 'fas fa-database',
                                        'icon_color' => 'text-danger',
                                        'children' => [
                                            [
                                                'title' => 'Customers',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=n001',
                                                'permission' => '122_y'
                                            ],
                                            [
                                                'title' => 'Cash',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=n002',
                                                'permission' => null
                                            ],
                                            [
                                                'title' => 'Bank',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=n003',
                                                'permission' => null
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Projects',
                                'icon' => 'fas fa-hotel',
                                'chinese' => '工程',
                                'children' => [
                                    [
                                        'title' => 'Project List',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=c000',
                                        'chinese' => '目录',
                                        'permission' => '3_y'
                                    ],
                                    [
                                        'title' => 'Project Properties',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-success',
                                        'chinese' => '特性',
                                        'children' => [
                                            [
                                                'title' => 'Documentation',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'href' => '?page=c100',
                                                'chinese' => '文档',
                                                'permission' => '5_y'
                                            ],
                                            [
                                                'title' => 'Bill Of Quantity',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'href' => '?page=c101',
                                                'permission' => '34_y'
                                            ],
                                            [
                                                'title' => 'Scheduling',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'href' => '?page=c103',
                                                'permission' => '37_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Budgeting',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-warning',
                                        'chinese' => '预算编制',
                                        'children' => [
                                            [
                                                'title' => 'RAP Index',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=c110',
                                                'chinese' => '目录',
                                                'permission' => '6_y'
                                            ],
                                            [
                                                'title' => 'RAP Conversion',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=c120',
                                                'chinese' => '转换',
                                                'permission' => '25_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Transaction',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-danger',
                                        'chinese' => '交易',
                                        'children' => [
                                            [
                                                'title' => '1000 Preliminaries',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=c232',
                                                'permission' => '73_y'
                                            ],
                                            [
                                                'title' => '2000 Material',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=J000',
                                                'permission' => '10_y'
                                            ],
                                            [
                                                'title' => '3000 Subkontraktor',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=s001',
                                                'permission' => '87_y'
                                            ],
                                            [
                                                'title' => '4000 Mandor Borong',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=c258',
                                                'permission' => '74_y'
                                            ],
                                            [
                                                'title' => '5000 Alat',
                                                'icon' => 'far fa-dot-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=c301',
                                                'permission' => '74_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Logistics',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-purple',
                                        'chinese' => '后勤',
                                        'children' => [
                                            [
                                                'title' => 'Dashboard',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-purple',
                                                'href' => '?page=c226',
                                                'permission' => '11_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Progress',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-fuchsia',
                                        'chinese' => '进展',
                                        'children' => [
                                            [
                                                'title' => 'Work',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-fuchsia',
                                                'href' => '?page=c310',
                                                'permission' => '35_y'
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Finance',
                                'icon' => 'fas fa-money-bill-1-wave',
                                'children' => [
                                    [
                                        'title' => 'Dashboard',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d200',
                                        'permission' => '38_y'
                                    ],
                                    [
                                        'title' => 'Cash Bank',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d230',
                                        'permission' => '111_y'
                                    ],
                                    [
                                        'title' => 'Manual Vendor Bills',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d240&' . ('detail_1=1'),
                                        'permission' => '112_y'
                                    ],
                                    [
                                        'title' => 'Sales Invoice',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d250',
                                        'permission' => '113_y'
                                    ],
                                    [
                                        'title' => 'Bank Reconcile',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d253',
                                        'permission' => '124_y'
                                    ],
                                    [
                                        'title' => 'DP Reconcile',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d255',
                                        'permission' => '166_y'
                                    ],
                                    [
                                        'title' => 'Deposits',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=d256',
                                        'permission' => '168_y'
                                    ],
                                    [
                                        'title' => 'Payment',
                                        'icon' => 'fas fa-money-bill-1-wave',
                                        'icon_color' => 'text-info',
                                        'children' => []
                                    ],
                                    [
                                        'title' => 'Invoicing',
                                        'icon' => 'fas fa-money-bill-1-wave',
                                        'icon_color' => 'text-success',
                                        'children' => [
                                            [
                                                'title' => 'Project',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'href' => '?page=d110&TabWindow=0',
                                                'permission' => '36_y'
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Tax',
                                'icon' => 'fa-solid fa-scale-unbalanced-flip',
                                'children' => [
                                    [
                                        'title' => 'Dashboard',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=f000',
                                        'permission' => '78_y'
                                    ],
                                    [
                                        'title' => 'VAT Incoming',
                                        'icon' => 'fa-solid fa-turn-down',
                                        'icon_color' => 'text-success',
                                        'href' => 'media?page=f100&' . ('detail_1=2'),
                                        'permission' => '120_y'
                                    ],
                                    [
                                        'title' => 'VAT Outgoing',
                                        'icon' => 'fa-solid fa-turn-up',
                                        'icon_color' => 'text-danger',
                                        'href' => 'media?page=f200&' . ('detail_1=2'),
                                        'permission' => '13_y'
                                    ],
                                    [
                                        'title' => 'VAT Transaction',
                                        'icon' => 'fa-solid fa-retweet',
                                        'icon_color' => 'text-warning',
                                        'href' => 'media?page=f400&' . ('detail_1=1'),
                                        'permission' => '128_y'
                                    ],
                                    [
                                        'title' => 'WHT Transaction',
                                        'icon' => 'fa-solid fa-retweet',
                                        'icon_color' => 'text-warning',
                                        'href' => 'media?page=f300&' . ('detail_1=3'),
                                        'permission' => '128_y'
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Accounting',
                                'icon' => 'fa-solid fa-solid fa-book-open',
                                'children' => [
                                    [
                                        'title' => 'Dashboard',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=k000',
                                        'permission' => '114_y'
                                    ],
                                    [
                                        'title' => 'Manual Journal',
                                        'icon' => 'fas fa-book-medical',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=k100&' . ('detail_1=1'),
                                        'permission' => '115_y'
                                    ],
                                    [
                                        'title' => 'Assets',
                                        'icon' => 'fas fa-hotel',
                                        'icon_color' => 'text-warning',
                                        'href' => '?page=k200&' . ('detail_1=1'),
                                        'permission' => null
                                    ],
                                    [
                                        'title' => 'Module Settings',
                                        'icon' => 'fas fa-gear',
                                        'icon_color' => 'text-danger',
                                        'href' => '?page=k300&' . ('detail_1=1'),
                                        'permission' => null
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Asset Management',
                                'icon' => 'fas fa-landmark',
                                'children' => [
                                    [
                                        'title' => 'Dashboard',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=h200',
                                        'permission' => '41_y'
                                    ],
                                    [
                                        'title' => 'Outstanding Transaction',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=h000',
                                        'permission' => '51_y'
                                    ],
                                    [
                                        'title' => 'Asset List',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=h001',
                                        'permission' => '53_y'
                                    ],
                                    [
                                        'title' => 'On-site Request',
                                        'icon' => 'far fa-circle',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=h100',
                                        'permission' => '141_y'
                                    ]
                                ]
                            ],
                            [
                                'title' => '6000 Payroll',
                                'icon' => 'fa-solid fa-user-tie',
                                'children' => [
                                    [
                                        'title' => 'Dashboard',
                                        'icon' => 'far fa-star',
                                        'icon_color' => 'text-info',
                                        'href' => '?page=a100',
                                        'permission' => '77_y'
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Report',
                                'icon' => 'fas fa-solid fa-file-lines',
                                'chinese' => '报',
                                'children' => [
                                    [
                                        'title' => '1000 Preliminaries',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-info',
                                        'children' => [
                                            [
                                                'title' => 'Daily Transaction',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r110',
                                                'permission' => null
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => '6000 Payroll',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-info',
                                        'children' => [
                                            [
                                                'title' => 'Employee List',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r601',
                                                'permission' => null
                                            ],
                                            [
                                                'title' => 'Attendance List',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r602',
                                                'permission' => null
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Inventory',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-info',
                                        'chinese' => '库存',
                                        'children' => [
                                            [
                                                'title' => '(Temp) StockCard Detail',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r101',
                                                'permission' => '32_y'
                                            ],
                                            [
                                                'title' => '(Temp) StockCard',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r102',
                                                'permission' => '33_y'
                                            ],
                                            [
                                                'title' => '(Temp) StockCard Periodic',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r103',
                                                'permission' => '72_y'
                                            ],
                                            [
                                                'title' => '(Temp) Received & Issued',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r401',
                                                'permission' => '95_y'
                                            ],
                                            [
                                                'title' => '(Batch) Stockcard Position',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r105',
                                                'permission' => '33_y'
                                            ],
                                            [
                                                'title' => '(Batch) Stockcard Detail',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r106',
                                                'permission' => '32_y'
                                            ],
                                            [
                                                'title' => '(Batch) Stockcard Periodic',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r107',
                                                'permission' => '72_y'
                                            ],
                                            [
                                                'title' => '(Batch) Received & Issued',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-info',
                                                'href' => '?page=r108',
                                                'permission' => '95_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Project',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-success',
                                        'children' => [
                                            [
                                                'title' => 'Budgeting (New)',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-success',
                                                'href' => '?page=r216',
                                                'permission' => null
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Accounting',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-warning',
                                        'children' => [
                                            [
                                                'title' => 'Journal Item (New)',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=r305',
                                                'permission' => null
                                            ],
                                            [
                                                'title' => 'Journal',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=r301',
                                                'permission' => '94_y'
                                            ],
                                            [
                                                'title' => 'General Ledger',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=r302',
                                                'permission' => '132_y'
                                            ],
                                            [
                                                'title' => 'Trial Balance',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=r303',
                                                'permission' => '133_y'
                                            ],
                                            [
                                                'title' => 'Profit & Loss Statement',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-warning',
                                                'href' => '?page=r304',
                                                'permission' => '134_y'
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Finance',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-danger',
                                        'children' => [
                                            [
                                                'title' => 'Cash Bank',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r502',
                                                'permission' => '137_y'
                                            ],
                                            [
                                                'title' => 'AP Aging',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r503',
                                                'permission' => '138_y'
                                            ],
                                            [
                                                'title' => 'AR Aging',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r504',
                                                'permission' => '139_y'
                                            ],
                                            [
                                                'title' => 'Sales',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r506',
                                                'permission' => null
                                            ],
                                            [
                                                'title' => 'Purchase',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r507',
                                                'permission' => null
                                            ]
                                        ]
                                    ],
                                    [
                                        'title' => 'Tax',
                                        'icon' => 'fas fa-solid fa-file-lines',
                                        'icon_color' => 'text-danger',
                                        'children' => [
                                            [
                                                'title' => 'Wht',
                                                'icon' => 'far fa-circle',
                                                'icon_color' => 'text-danger',
                                                'href' => '?page=r701',
                                                'permission' => null
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Software Info',
                                'icon' => 'fa-solid fa-circle-info',
                                'href' => '?page=z000',
                                'permission' => null
                            ],
                            [
                                'title' => 'LogOut',
                                'icon' => 'fa-solid fa-sign-out-alt',
                                'icon_color' => 'text-danger',
                                'href' => 'logout',
                                'title_color' => 'text-danger',
                                'permission' => null
                            ]
                        ];

                        // Recursive function to render menu items
                        function renderMenuItem($item, $level = 0) {
                            global $ValidasiAccess;
                            
                            // Check permission if required
                            if (isset($item['permission']) && $item['permission'] !== null) {
                                if (!in_array($item['permission'], $ValidasiAccess)) {
                                    return '';
                                }
                            }
                            
                            $hasChildren = isset($item['children']) && !empty($item['children']);
                            $href = isset($item['href']) ? $item['href'] : '#';
                            $icon = isset($item['icon']) ? $item['icon'] : '';
                            $iconColor = isset($item['icon_color']) ? $item['icon_color'] : '';
                            $title = isset($item['title']) ? $item['title'] : '';
                            $chinese = isset($item['chinese']) ? $item['chinese'] : '';
                            $onclick = isset($item['onclick']) ? 'onclick="' . $item['onclick'] . '"' : '';
                            $titleColor = isset($item['title_color']) ? $item['title_color'] : '';
                            
                            $iconClass = 'nav-icon ' . $icon;
                            if ($iconColor) {
                                $iconClass .= ' ' . $iconColor;
                            }
                            
                            $output = '<li class="nav-item">';
                            $output .= '<a href="' . htmlspecialchars($href) . '" class="nav-link" ' . $onclick . '>';
                            $output .= '<i class="' . $iconClass . '"></i>';
                            $output .= '<p' . ($titleColor ? ' class="' . $titleColor . '"' : '') . '>';
                            $output .= htmlspecialchars($title);
                            
                            if ($hasChildren) {
                                $output .= '<i class="fas fa-angle-left right"></i>';
                            }
                            
                            if ($chinese) {
                                $output .= '<span class="right text-lime">' . htmlspecialchars($chinese) . '</span>';
                            }
                            
                            $output .= '</p>';
                            $output .= '</a>';
                            
                            if ($hasChildren) {
                                $output .= '<ul class="nav nav-treeview">';
                                foreach ($item['children'] as $child) {
                                    $rendered = renderMenuItem($child, $level + 1);
                                    if ($rendered) {
                                        $output .= $rendered;
                                    }
                                }
                                $output .= '</ul>';
                            }
                            
                            $output .= '</li>';
                            return $output;
                        }

                        // Render all menu items
                        foreach ($menuItems as $item) {
                            echo renderMenuItem($item);
                        }
                        ?>
                    </ul>
                </nav>

            </div>
            <!-- /.sidebar -->
        </aside>
