<?php

header("Content-Type: application/json; charset=UTF-8");

include_once "components/connection.php";

$q = strtolower(trim($_GET["q"] ?? ""));

$a = [
    "products" => [],
    "blogs" => [],
    "team" => [],
    "pages" => [],
    "footer" => []
];

if (strlen($q) >= 2) {

    $x = "%" . $q . "%";

    // PRODUCTS
    $b = $connection->prepare(
        "SELECT id, name, tag
        FROM products
        WHERE LOWER(name) LIKE LOWER(?)
        OR LOWER(tag) LIKE LOWER(?)
        OR LOWER(description) LIKE LOWER(?)
        LIMIT 5"
    );

    $b->bind_param("sss", $x, $x, $x);
    $b->execute();

    $c = $b->get_result();

    while ($d = $c->fetch_assoc()) {
        $a["products"][] = [
            "name" => $d["name"],
            "detail" => $d["tag"],
            "url" => "product_detail.php?id=" . (int) $d["id"]
        ];
    }

    $b->close();


    // BLOGS
    $b = $connection->prepare(
        "SELECT id, title, classification
        FROM blogs
        WHERE status = 'Published'
        AND (
            LOWER(title) LIKE LOWER(?)
            OR LOWER(description) LIKE LOWER(?)
        )
        LIMIT 5"
    );

    $b->bind_param("ss", $x, $x);
    $b->execute();

    $c = $b->get_result();

    while ($d = $c->fetch_assoc()) {
        $a["blogs"][] = [
            "name" => $d["title"],
            "detail" => $d["classification"],
            "url" => "blog_detail.php?id=" . (int) $d["id"]
        ];
    }

    $b->close();


    // TEAM
    $b = $connection->prepare(
        "SELECT id, name, position
        FROM team
        WHERE LOWER(name) LIKE LOWER(?)
        OR LOWER(position) LIKE LOWER(?)
        LIMIT 5"
    );

    $b->bind_param("ss", $x, $x);
    $b->execute();

    $c = $b->get_result();

    while ($d = $c->fetch_assoc()) {
        $a["team"][] = [
            "name" => $d["name"],
            "detail" => $d["position"],
            "url" => "team.php#person-" . (int) $d["id"]
        ];
    }

    $b->close();


    // WEBSITE PAGES
    $b = [

        [
            "name" => "Home",
            "detail" => "Main Page",
            "url" => "index.php",
            "terms" => ["home", "homepage", "main page", "main"]
        ],

        [
            "name" => "Shop",
            "detail" => "Inventory",
            "url" => "shop.php",
            "terms" => ["shop", "store", "inventory", "products"]
        ],

        [
            "name" => "About",
            "detail" => "About BodyVault",
            "url" => "about.php",
            "terms" => ["about", "about us", "company"]
        ],

        [
            "name" => "Team",
            "detail" => "Personnel",
            "url" => "team.php",
            "terms" => ["team", "personnel", "staff", "employees"]
        ],

        [
            "name" => "Archive",
            "detail" => "Blog Archives",
            "url" => "blog.php",
            "terms" => ["archive", "archives", "blog", "blogs", "articles"]
        ],

        [
            "name" => "Contact",
            "detail" => "Communication Division",
            "url" => "contact.php",
            "terms" => ["contact", "contact us", "message", "communication"]
        ],

        [
            "name" => "Shopping Cart",
            "detail" => "Your Selected Inventory",
            "url" => "cart.php",
            "terms" => ["cart", "shopping cart", "basket", "my cart"]
        ],

        [
            "name" => "My Account",
            "detail" => "Account Activity",
            "url" => "customer_activity.php",
            "terms" => [
                "my account",
                "account activity",
                "account",
                "activity",
                "order history",
                "orders",
                "transactions",
                "receipts"
            ]
        ],

        [
            "name" => "My Wishlist",
            "detail" => "Customer Wishlist",
            "url" => "customer_wishlist.php",
            "terms" => [
                "wishlist",
                "wish list",
                "my wishlist",
                "wishlist search"
            ]
        ],

        [
            "name" => "My Favourites",
            "detail" => "Customer Favourites",
            "url" => "customer_favourite.php",
            "terms" => [
                "favourite",
                "favourites",
                "favorite",
                "favorites",
                "my favourite",
                "my favourites",
                "my favorite",
                "my favorites"
            ]
        ],

        [
            "name" => "Terms of Use",
            "detail" => "Website Terms & Conditions",
            "url" => "term.php",
            "terms" => [
                "terms",
                "term",
                "terms of use",
                "terms and conditions",
                "conditions"
            ]
        ],

        [
            "name" => "Login",
            "detail" => "Restricted Access",
            "url" => "login.php",
            "terms" => ["login", "log in", "sign in", "authenticate"]
        ],

        [
            "name" => "Register",
            "detail" => "Request an Account",
            "url" => "register.php",
            "terms" => [
                "register",
                "registration",
                "sign up",
                "signup",
                "create account",
                "new account"
            ]
        ]

    ];

    foreach ($b as $c) {

        foreach ($c["terms"] as $d) {

            if (strpos($d, $q) !== false || strpos($q, $d) !== false) {

                $a["pages"][] = [
                    "name" => $c["name"],
                    "detail" => $c["detail"],
                    "url" => $c["url"]
                ];

                break;
            }
        }
    }


    // FOOTER SECTIONS
    $b = [

        [
            "name" => "Navigation",
            "detail" => "Footer Section",
            "url" => "index.php#footer_navigation",
            "terms" => ["navigation", "footer navigation"]
        ],

        [
            "name" => "Account Access",
            "detail" => "Footer Section",
            "url" => "index.php#footer_account",
            "terms" => [
                "account access",
                "footer account",
                "logout",
                "log out",
                "sign out",
                "signout"
            ]
        ],

        [
            "name" => "External Networks",
            "detail" => "Footer Section",
            "url" => "index.php#footer_networks",
            "terms" => [
                "external networks",
                "social media",
                "facebook",
                "twitter",
                "instagram",
                "linkedin",
                "pinterest"
            ]
        ],

        [
            "name" => "Network Updates",
            "detail" => "Footer Section",
            "url" => "index.php#footer_updates",
            "terms" => [
                "network update",
                "network updates",
                "newsletter",
                "subscribe"
            ]
        ]

    ];

    foreach ($b as $c) {

        foreach ($c["terms"] as $d) {

            if (strpos($d, $q) !== false || strpos($q, $d) !== false) {

                $a["footer"][] = [
                    "name" => $c["name"],
                    "detail" => $c["detail"],
                    "url" => $c["url"]
                ];

                break;
            }
        }
    }
}

echo json_encode($a);

$connection->close();

?>