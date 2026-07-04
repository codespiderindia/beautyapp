<?php

return [
    'paths' => [
        
        "/client_register" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "signup profile",
                "description" => "signup profile",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    
                    [
                        "in" => "formData",
                        "name" => "email",
                        "description" => "Enter email",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "password",
                        "description" => "Enter password",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "c_password",
                        "description" => "Enter c_password",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "role_id",
                        "description" => "Enter role_id should be 3",
                        "required" => false,
                        "type" => 'string',
                    ]
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/clent_profile_update" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "client profile update",
                "description" => "client profile update",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                    [
                        "in" => "formData",
                        "name" => "user_id",
                        "description" => "user_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "last_step",
                        "description" => "last_step",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "address",
                        "description" => "Enter address",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "postcode",
                        "description" => "Enter postcode",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "city",
                        "description" => "Enter city",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "country",
                        "description" => "Enter country",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "phone_number",
                        "description" => "Enter phone_number",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "action",
                        "description" => "action will be verify",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "mobile_otp",
                        "description" => "Enter mobile_otp",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "email_otp",
                        "description" => "Enter email_otp",
                        "required" => false,
                        "type" => 'string',
                    ]
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/create-lead" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "create lead",
                "description" => "create lead",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "in" => "formData",
                        "name" => "category_id",
                        "description" => "category_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "detail",
                        "description" => "detail",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "date",
                        "description" => "date format will yyyyy-mm-dd",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "time",
                        "description" => "time",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "address",
                        "description" => "address",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "postal_code",
                        "description" => "postal_code",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "city",
                        "description" => "city",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "country",
                        "description" => "country",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "latitude",
                        "description" => "latitude",
                        "required" => false,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "longitude",
                        "description" => "longitude",
                        "required" => false,
                        "type" => 'string',
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/client-lead-list" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "client-lead list",
                "description" => "client-lead list",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ]
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
         ],
         "/client-lead-provider" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "client-lead provider",
                "description" => "client-lead provider",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                    ],
                    [
                        "in" => "query",
                        "name" => "lead_id",
                        "description" => "lead_id",
                        "required" => false,
                        "type" => 'string',
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
         ],
         "/notification-list" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "notification list",
                "description" => "notification list",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
         ],
        //  "/provider-list" => [
        //     "get" => [
        //         "tags" => [
        //             "account"
        //         ],
        //         "summary" => "provider list",
        //         "description" => "provider list",
        //         "consumes" => [
        //             "multipart/form-data"
        //         ],
        //         "produces" => [
        //             "application/json"
        //         ],
        //         "parameters" => [
        //             [
        //                 "name" => "Authorization",
        //                 "in" => "header",
        //                 "description" => "Access Token",
        //                 "required" => true,
        //                 "type" => "string",
        //                 "format" => "int64"
        //             ],
        //             [
        //                 "in" => "query",
        //                 "name" => "lead_id",
        //                 "description" => "lead_id",
        //                 "required" => false,
        //                 "type" => 'string',
        //             ],
        //             [
        //                 "in" => "query",
        //                 "name" => "distance",
        //                 "description" => "distance",
        //                 "required" => false,
        //                 "type" => 'string',
        //             ],
        //         ],
        //         "responses" => [
        //             "default" => [
        //                 "description" => "successful operation"
        //             ]
        //         ]
        //     ]
        //  ],
         "/client-lead-update" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "lead update",
                "description" => "lead update",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "lead_id",
                        "in" => "query",
                        "description" => "lead_id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "status",
                        "in" => "query",
                        "description" => "status",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64",
                        "enum"=>['close','find_another']
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
         "/create-appointment" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "create appointment",
                "description" => "create appointment",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "in" => "formData",
                        "name" => "lead_id",
                        "description" => "lead_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "provider_id",
                        "description" => "provider_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    // [
                    //     "in" => "formData",
                    //     "name" => "service_id",
                    //     "description" => "service_id",
                    //     "required" => true,
                    //     "type" => 'string',
                    // ],
                   
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/provider_detail" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "provider detail",
                "description" => "provider detail",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "in" => "query",
                        "name" => "provider_id",
                        "description" => "provider_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "query",
                        "name" => "lead_id",
                        "description" => "lead_id",
                        "required" => false,
                        "type" => 'string',
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/appointment-rating" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => " appointment rating",
                "description" => "appointment rating",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "in" => "formData",
                        "name" => "appointment_id",
                        "description" => "appointment_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                     [
                        "in" => "formData",
                        "name" => "provider_id",
                        "description" => "provider_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "review",
                        "description" => "review",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "rating",
                        "description" => "rating",
                        "required" => true,
                        "type" => 'string',
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/provider-document" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "provider-document",
                "description" => "provider-document",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                    [
                        "in" => "formData",
                        "name" => "user_id",
                        "description" => "user_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "identity_proof",
                        "description" => "identity_proof",
                        "required" => true,
                        "type" => 'file',
                    ],
                    [
                        "in" => "formData",
                        "name" => "address_proof",
                        "description" => "address_proof",
                        "required" => true,
                        "type" => 'file',
                    ],
                    [
                        "in" => "formData",
                        "name" => "right_to_work_proof",
                        "description" => "right_to_work_proof",
                        "required" => false,
                        "type" => 'file',
                    ],
                    [
                        "in" => "formData",
                        "name" => "qualification",
                        "description" => "qualification",
                        "required" => false,
                        "type" => 'file',
                    ],
                    [
                        "in" => "formData",
                        "name" => "insurance_certificate",
                        "description" => "insurance_certificate",
                        "required" => false,
                        "type" => 'file',
                    ],
                    [
                        "in" => "formData",
                        "name" => "incorporation_certificate",
                        "description" => "incorporation_certificate",
                        "required" => false,
                        "type" => 'file',
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/add-provider-service" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "add-provider-service",
                "description" => "add-provider-service",
                "consumes" => [
                    "multipart/form-data"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "in" => "formData",
                        "name" => "category_id",
                        "description" => "category_id",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "service_name",
                        "description" => "service_name",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "duration",
                        "description" => "duration in hours",
                        "required" => true,
                        "type" => 'string',
                    ],
                    [
                        "in" => "formData",
                        "name" => "price",
                        "description" => "price",
                        "required" => false,
                        "type" => 'string',
                    ],
                    
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],
        "/social-login" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "Login/signup with Social",
                "description" => "Login/signup with Social",
                "operationId" => "social-login",
                "consumes" => [
                    "application/json"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "in" => "body",
                        "name" => "body",
                        "description" => "role should be mentor/user and type google/facebook",
                        "required" => false,
                        "schema" => [
                            '$ref' => "#/definitions/socialLogin"
                        ]
                    ]
                ],
                "responses" => [
                    
                ]
            ]
        ],
        "/login" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "Login a user",
                "description" => "Login for User",
                "operationId" => "login",
                "consumes" => [
                    "application/json"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "in" => "body",
                        "name" => "body",
                        "description" => "role will be mentor/user",
                        "required" => false,
                        "schema" => [
                            '$ref' => "#/definitions/login_user"
                        ]
                    ]
                ],
                "responses" => [
                ]
            ]
        ],
        // "/account-verification" => [
        //     "post" => [
        //         "tags" => [
        //             "account"
        //         ],
        //         "summary" => "account verification",
        //         "description" => "account verification",
        //         "operationId" => "account verification",
        //         "consumes" => [
        //             "application/json"
        //         ],
        //         "produces" => [
        //             "application/json"
        //         ],
        //         "parameters" => [
        //             [
        //                 "name" => "access-token",
        //                 "in" => "header",
        //                 "description" => "Access Token",
        //                 "required" => true,
        //                 "type" => "string",
        //                 "format" => "int64"
        //             ],
        //             [
        //                 "in" => "formData",
        //                 "name" => "name",
        //                 "description" => "Full name",
        //                 "required" => true,
        //                 "type" => 'string',
        //             ],
        //             [
        //                 "in" => "formData",
        //                 "name" => "id_proof",
        //                 "description" => "Id proof",
        //                 "required" => true,
        //                 "type" => 'file',
        //             ],
        //             [
        //                 "in" => "formData",
        //                 "name" => "mobile_no",
        //                 "description" => "mobile number",
        //                 "required" => true,
        //                 "type" => 'string',
        //             ],
        //             [
        //                 "in" => "formData",
        //                 "name" => "message",
        //                 "description" => "message",
        //                 "required" => true,
        //                 "type" => 'string',
        //             ]
                    
        //         ],
        //         "responses" => [
        //         ]
        //     ]
        // ],
        // "/verify-mobile-username" => [
        //     "post" => [
        //         "tags" => [
        //             "account"
        //         ],
        //         "summary" => "verify-mobile-username",
        //         "description" => "verify-mobile-username",
        //         "operationId" => "verify-mobile-username",
        //         "consumes" => [
        //             "application/json"
        //         ],
        //         "produces" => [
        //             "application/json"
        //         ],
        //         "parameters" => [
        //             [
        //                 "in" => "body",
        //                 "name" => "body",
        //                 "description" => "",
        //                 "required" => false,
        //                 "schema" => [
        //                     '$ref' => "#/definitions/verify_code_def"
        //                 ]
        //             ]
        //         ],
        //         "responses" => [
        //         ]
        //     ]
        // ],
        "/forgot-password" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "forgot password",
                "description" => "forgot password",
                "operationId" => "forgot password",
                "consumes" => [
                    "application/json"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "in" => "body",
                        "name" => "body",
                        "description" => "",
                        "required" => false,
                        "schema" => [
                            '$ref' => "#/definitions/forgot_password"
                        ]
                    ]
                ],
                "responses" => [
                ]
            ]
        ],
        "/reset-password" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "reset password",
                "description" => "reset password",
                "operationId" => "reset password",
                "consumes" => [
                    "application/json"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "in" => "body",
                        "name" => "body",
                        "description" => "",
                        "required" => false,
                        "schema" => [
                            '$ref' => "#/definitions/reset_password_def"
                        ]
                    ]
                ],
                "responses" => [
                ]
            ]
        ],
        "/change-password" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "change password",
                "description" => "change password",
                "operationId" => "change password",
                "consumes" => [
                    "application/json"
                ],
                "produces" => [
                    "application/json"
                ],
                "parameters" => [
                    [
                        "name" => "access-token",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                    ],
                    [
                        "in" => "body",
                        "name" => "body",
                        "description" => "",
                        "required" => false,
                        "schema" => [
                            '$ref' => "#/definitions/change_password_def"
                        ]
                    ]
                ],
                "responses" => [
                ]
            ]
        ],
          "/logout" => [
            "post" => [
                "tags" => [
                    "account"
                ],
                "summary" => "Logout User",
                "description" => "",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "access-token",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                    ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        // "/get-user-detail" => [
        //     "get" => [
        //         "tags" => [
        //             "account"
        //         ],
        //         "summary" => "User detail",
        //         "description" => "User detail",
        //         "consumes" => [
        //             "application/json"
        //         ], "parameters" => [
        //             [
        //                 "name" => "access-token",
        //                 "in" => "header",
        //                 "description" => "Access Token",
        //                 "required" => true,
        //                 "type" => "string",
        //                 "format" => "int64"
        //             ],
        //         ],
        //         "responses" => [
        //             "405" => [
        //                 "description" => "Invalid input"
        //             ]
        //         ],
        //     ],
        // ],
        "/lead_list" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "lead_list",
                "description" => "lead_list",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "page",
                        "in" => "query",
                        "description" => "query",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/appointment_list" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "appointment_list",
                "description" => "appointment_list",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "page",
                        "in" => "query",
                        "description" => "query",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/lead-detail" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "lead-detail",
                "description" => "lead-detail",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "id",
                        "in" => "query",
                        "description" => "id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/appointment-detail" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "appointment-detail",
                "description" => "appointment-detail",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "id",
                        "in" => "query",
                        "description" => "id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/lead-confirm" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "lead confirm",
                "description" => "lead confirm",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "lead_id",
                        "in" => "query",
                        "description" => "lead_id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "status",
                        "in" => "query",
                        "description" => "status",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64",
                        "enum"=>['accept','decline']
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/update-appointment-status" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "update status",
                "description" => "update status",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "id",
                        "in" => "query",
                        "description" => "id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     [
                        "name" => "status",
                        "in" => "query",
                        "description" => "id",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64",
                        "enum"=>['cancelled','completed','arrived']
                     ],
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ],
        "/appointment-graph" => [
            "get" => [
                "tags" => [
                    "account"
                ],
                "summary" => "appointment graph",
                "description" => "appointment graph",
                "consumes" => [
                    "application/json"
                ], "parameters" => [
                    [
                        "name" => "Authorization",
                        "in" => "header",
                        "description" => "Access Token",
                        "required" => true,
                        "type" => "string",
                        "format" => "int64"
                     ],
                     
                ],
                "responses" => [
                    "405" => [
                        "description" => "Invalid input"
                    ]
                ],
            ],
        ]
    ],
    'definitions' => [
        'login_user' => [
            'type' => "object",
            'properties' => [
                'email' => [
                    'type' => 'string'
                ],
                'password' => [
                    'type' => 'string'
                ],
                'device_id' => [
                    'type' => 'string'
                ],
                'device_type' => [
                    'type' => 'string'
                ],
                'certification_type' => [
                    'type' => 'string'
                ]
            ],
            'xml' => [
                'name' => "Login"
            ]
        ],
        'resend_code' => [
            'type' => "object",
            'properties' => [
                'email' => [
                    'type' => 'string'
                ]
            ],
            'xml' => [
                'name' => "resend_code"
            ]
        ],
        'check_verify_def' => [
            'type' => "object",
            'properties' => [
                'email' => [
                    'type' => 'string'
                ]
            ],
            'xml' => [
                'name' => "resend_code"
            ]
        ],
        'verify_code_def' => [
            'type' => "object",
            'properties' => [
                'value' => [
                    'type' => 'string'
                ],
                 'type' => [
                    'type' => 'string'
                ],
                
            ],
            'xml' => [
                'name' => "verify_code1"
            ]
        ],
        'forgot_password' => [
            'type' => "object",
            'properties' => [
                'email' => [
                    'type' => 'string'
                ]
            ],
            'xml' => [
                'name' => "forgot_password"
            ]
        ],
        'change_password_def'=>[
            'type' => "object",
            'properties' => [
                'current_password' => [
                    'type' => 'string'
                ],
                'new_password' => [
                    'type' => 'string'
                ],
                'confirm_password' => [
                    'type' => 'string'
                ]
              
            ],
            'xml' => [
                'name' => "change_password"
            ]
        ],
        'reset_password_def' => [
            'type' => "object",
            'properties' => [
                'mobile_no' => [
                    'type' => 'string'
                ],
                'password' => [
                    'type' => 'string'
                ]
              
            ],
            'xml' => [
                'name' => "reset_password"
            ]
        ],
         'socialLogin' => [
            'type' => "object",
            'properties' => [
                'type' => [
                    'type' => 'string',
                    'enum' => ['google','facebook','twitter']
                ],
                'first_name' => [
                    'type' => 'string'
                ],
                'last_name' => [
                    'type' => 'string'
                ],
                'email' => [
                    'type' => 'string'
                ],
                'profile_image' => [
                    'type' => 'string'
                ],
                'source_id' => [
                    'type' => 'string'
                ],
                'device_id' => [
                    'type' => 'string'
                ],
                'device_type' => [
                    'type' => 'string'
                ]
            ],
            'xml' => [
                'name' => "Login"
            ]
        ]
    ]
];
