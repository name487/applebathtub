<?php
$pageTitle = 'Product | Apple Bath Tub';
$pageDescription = 'Apple Bathing Systems product details.';
$pageStyles = ['product'];
$bodyClass = 'pdp';
include __DIR__ . '/includes/header.php';
?>
<div class="wrap" id="view"></div>
<section class="block soft" id="relatedBlock">
    <div class="wrap">
        <div class="title">
            <h2>Related Products</h2>
        </div>
        <div class="grid" id="related"></div>
    </div>
</section>
<button class="side-contact" id="sideContact" type="button">
    Contact Us
</button>
<div class="lightbox" id="light" role="dialog" aria-label="Image viewer">
    <button class="icon-btn x" id="lx" aria-label="Close">✕</button><button class="arrow l" id="lp"
        aria-label="Previous">‹</button><img id="limg" alt="" /><button class="arrow r" id="ln" aria-label="Next">
        ›
    </button>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
(function() {
    var id = new URLSearchParams(location.search).get("id"),
        p = APP.byId(id),
        view = document.getElementById("view"),
        esc = APP.esc;
    if (!p) {
        view.innerHTML =
            '<div class="empty">Product not found.<br><a class="btn" href="products.php">Browse products</a></div>';
        document.getElementById("relatedBlock").hidden =
            document.getElementById("sideContact").hidden = true;
        return;
    }
    document.title = p.name + " | Apple Bath Tub";
    var cat = APP.catOf(p.category),
        peers = PRODUCTS.filter(function(x) {
            return x.category === p.category;
        }),
        at = peers.indexOf(p);
    var prev = peers[(at - 1 + peers.length) % peers.length],
        next = peers[(at + 1) % peers.length];
    var series = p.series.filter(function(s) {
        return PACKAGES[s];
    });
    var colors =
        COLORS.products[p.id] || COLORS.categories[p.category] || [];
    var desc =
        p.desc ||
        (p.category === "bathtubs" ?
            "The " +
            p.name +
            " bathtub from the Apple " +
            p.series.map(APP.subName).join(", ") +
            " range is designed for comfort, relaxation and " +
            (series.length ?
                "hydrotherapy. Build your personalised hydromassage by choosing a series and package." :
                "a freestanding look that becomes the centrepiece of your bathroom.") :
            p.category === "steam-rooms" ?
            p.name +
            (p.sub === "steam-cabins" ?
                " steam room by Apple, bringing the steam bath to your bathroom." :
                " shower enclosure by Apple.") :
            p.name + " by Apple Bathing Systems.");

    function dim(s) {
        return APP.sizeText(s) + (s.ft ? " (" + s.ft + ")" : "");
    }

    function sizeName(s, i) {
        return s.label || s.mm || "Size " + (i + 1);
    }

    var rows = [
        [
            "Category",
            cat.name + (p.sub !== cat.id ? " / " + APP.subName(p.sub) : ""),
        ],
    ];
    p.sizes.forEach(function(s) {
        rows.push([
            s.label ? "Size (" + s.label + ")" : "Size",
            dim(s) + (s.h ? " / Height H1 - H2: " + s.h : ""),
        ]);
    });
    if (colors.length) rows.push(["Colour", colors.join(", ")]);
    if (series.length)
        rows.push(["Series", series.map(APP.subName).join(", ")]);
    Object.keys(p.specs).forEach(function(k) {
        if (k !== "Dimension (mm)") rows.push([k, p.specs[k]]);
    });

    /* photo that represents a series: image files are named after their catalogue page */
    var PAGES = {
        "j-series": [20, 33],
        "jx-series": [36, 41],
        "star-series": [72, 87],
        "classic-series": [44, 53],
        "cascade-series": [56, 69],
    };

    function seriesPhoto(s) {
        var photos = p.images.slice(0, p.images.length - p.drawingCount);
        for (var i = 0; i < photos.length; i++) {
            var m = photos[i].match(/-p(\d+)/);
            if (m && +m[1] >= PAGES[s][0] && +m[1] <= PAGES[s][1]) return i;
        }
        return 0;
    }

    function choice(group, value, label, extra, on) {
        return (
            '<label class="' +
            group +
            '-opt"><input type="radio" name="' +
            group +
            '" value="' +
            esc(value) +
            '"' +
            (on ? " checked" : "") +
            ">" +
            (extra || "") +
            "<span>" +
            esc(label) +
            "</span></label>"
        );
    }

    function block(title, cls, html) {
        return (
            '<fieldset class="opt ' +
            cls +
            '"><legend>' +
            title +
            "</legend><div>" +
            html +
            "</div></fieldset>"
        );
    }

    var shareUrl = encodeURIComponent(location.href),
        shareText = encodeURIComponent(p.name + " - " + SITE.brand);
    var share = [
        [
            "Facebook",
            "https://www.facebook.com/sharer/sharer.php?u=" + shareUrl,
            '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8Z"/>',
        ],
        [
            "X (Twitter)",
            "https://twitter.com/intent/tweet?url=" +
            shareUrl +
            "&text=" +
            shareText,
            '<path d="M4 4l16 16M20 4 4 20"/>',
        ],
        [
            "Email",
            "mailto:?subject=" + shareText + "&body=" + shareUrl,
            '<path d="M4 6h16v12H4V6Zm0 1 8 6 8-6"/>',
        ],
        [
            "Pinterest",
            "https://pinterest.com/pin/create/button/?url=" +
            shareUrl +
            "&media=" +
            encodeURIComponent(new URL(p.images[0], location.href).href) +
            "&description=" +
            shareText,
            '<path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm-3 17 3-11m-1 5c4 2 6-1 5-3.500S10 7 9 9s0 3 0 3"/>',
        ],
    ];

    var h =
        '<div class="product"><div class="gallery"><div class="stage" id="stage"><img id="main" alt="' +
        esc(p.name) +
        '"><button class="arrow l" id="gp" aria-label="Previous photo">‹</button><button class="arrow r" id="gn" aria-label="Next photo">›</button></div>' +
        '<div class="thumbs" id="thumbs">' +
        p.images
        .map(function(src, i) {
            return (
                '<button data-i="' +
                i +
                '" aria-label="Photo ' +
                (i + 1) +
                '"><img src="' +
                src +
                '" alt="" loading="lazy"></button>'
            );
        })
        .join("") +
        "</div></div>";

    h +=
        '<div class="summary"><div class="pcrumbs"><div><a href="index.php">Home</a> / <a href="products.php?cat=' +
        cat.id +
        (p.sub !== cat.id ? "&sub=" + p.sub : "") +
        '">' +
        APP.subName(p.sub) +
        "</a> / <b>" +
        esc(p.name) +
        "</b></div>" +
        '<div class="pnav"><a href="' +
        APP.url(prev) +
        '" title="Previous: ' +
        esc(prev.name) +
        '">‹</a><a href="products.php?cat=' +
        cat.id +
        '" title="All ' +
        cat.name +
        '"><svg viewBox="0 0 24 24"><path d="M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z"/></svg></a><a href="' +
        APP.url(next) +
        '" title="Next: ' +
        esc(next.name) +
        '">›</a></div></div>' +
        "<h1>" +
        esc(p.name) +
        '</h1><strong class="price" id="price" aria-live="polite">' + APP.money(APP.price(p)) + '</strong>' +
        (p.sizes.length ?
            '<p class="dim" id="dim">' + esc(dim(p.sizes[0])) + "</p>" :
            "") +
        '<p class="note">Contact us for delivery and installation details</p><p class="desc">' +
        esc(desc) +
        '</p><form id="options">';

    if (colors.length)
        h += block(
            "Select Color",
            "colors",
            colors
            .map(function(c, i) {
                return choice(
                    "color",
                    c,
                    c,
                    '<i style="background:' +
                    (COLORS.swatch[c] || "#ccc") +
                    '"></i>',
                    !i,
                );
            })
            .join(""),
        );
    if (p.sizes.length > 1)
        h += block(
            "Select Size",
            "sizes",
            p.sizes
            .map(function(s, i) {
                return choice("size", i, sizeName(s, i), "", !i);
            })
            .join(""),
        );
    if (series.length)
        h +=
        block(
            "Variations Available",
            "variants",
            series
            .map(function(s, i) {
                return choice(
                    "series",
                    s,
                    APP.subName(s).split(" ").slice(0, 2).join(" "),
                    '<img src="' + p.images[seriesPhoto(s)] + '" alt="">',
                    !i,
                );
            })
            .join(""),
        ) + block("Massage Package", "packs", "");

    h +=
        '</form><div class="chosen" id="chosen"></div>' +
        '<div class="buy"><div class="stepper"><button type="button" data-step="-1" aria-label="Decrease quantity">-</button><input id="qty" type="number" min="1" max="999" value="1" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase quantity">+</button></div>' +
        '<button class="gold" id="add" type="button">Add to Cart</button>' +
        APP.contactButtons(p) +
        "</div>" +
        '<div class="extra-links"><button type="button" data-wish="' +
        p.id +
        '" class="' +
        (APP.read("wishlist").indexOf(p.id) > -1 ? "on" : "") +
        '">' +
        APP.icon("heart") +
        'Add to wishlist</button><button type="button" id="ask">' +
        APP.icon(SITE.whatsapp ? "chat" : "") +
        (SITE.whatsapp ? "Ask on WhatsApp" : "") +
        "</button></div>" +
        '<div class="share"><span>Share:</span>' +
        share
        .map(function(s) {
            return (
                '<a href="' +
                s[1] +
                '" target="_blank" rel="noopener" aria-label="Share on ' +
                s[0] +
                '" title="' +
                s[0] +
                '"><svg viewBox="0 0 24 24">' +
                s[2] +
                "</svg></a>"
            );
        })
        .join("") +
        "</div></div></div>";

    var warranty = p.category === "bathtubs" || p.category === "spas";
    var assure = (
        warranty ?
        [
            ["15 Years", "Frame warranty"],
            ["5 Years", "Acrylic body warranty"],
            ["2 Years", "Component warranty"],
        ] :
        [
            ["3 Decades", "Of bathing solutions"],
            ["Made for India", "Designed to suit Indian conditions"],
            ["Custom Orders", "Tell us your requirement"],
        ]
    ).concat([
        ["Assistance", "Sales and after-sales support"]
    ]);
    h +=
        '<div class="assure">' +
        assure
        .map(function(a) {
            return "<div><b>" + a[0] + "</b><span>" + a[1] + "</span></div>";
        })
        .join("") +
        "</div>";

    var tabs = [
        ["Description", "<p>" + esc(desc) + "</p>"],
        [
            "Additional Information",
            "<table>" +
            rows
            .map(function(r) {
                return (
                    "<tr><th>" +
                    esc(r[0]) +
                    "</th><td>" +
                    esc(r[1]) +
                    "</td></tr>"
                );
            })
            .join("") +
            "</table>",
        ],
    ];
    if (series.length)
        tabs.push([
            "Package Features",
            '<h3 id="packName"></h3><ul class="checks" id="packList"></ul>',
        ]);
    tabs.push([
        "Warranty",
        (warranty ?
            '<ul class="checks"><li>15 years on frame</li><li>5 years on acrylic body</li><li>2 years on components (consumables are chargeable)</li></ul>' :
            "<p>The warranty for this product is as stated in your quotation or invoice.</p>") +
        '<p><a href="warranty.php">Read the full warranty terms</a></p>',
    ]);
    h +=
        '<div class="ptabs" id="ptabs">' +
        tabs
        .map(function(t, i) {
            return (
                '<button type="button" data-t="' +
                i +
                '" class="' +
                (i ? "" : "on") +
                '">' +
                t[0] +
                "</button>"
            );
        })
        .join("") +
        "</div>" +
        tabs
        .map(function(t, i) {
            return (
                '<div class="panel' + (i ? "" : " on") + '">' + t[1] + "</div>"
            );
        })
        .join("");
    view.innerHTML = h;

    /* gallery */
    var cur = 0,
        main = document.getElementById("main"),
        stage = document.getElementById("stage"),
        light = document.getElementById("light"),
        thumbs = document.getElementById("thumbs");

    function show(i) {
        cur = (i + p.images.length) % p.images.length;
        main.src = document.getElementById("limg").src = p.images[cur];
        thumbs.querySelectorAll("button").forEach(function(b, k) {
            b.classList.toggle("on", k === cur);
            if (k === cur)
                thumbs.scrollLeft =
                b.offsetLeft - thumbs.offsetLeft - thumbs.clientWidth / 2 + 41;
        });
    }
    thumbs.onclick = function(e) {
        var b = e.target.closest("button");
        if (b) show(+b.dataset.i);
    };
    ["gp", "lp"].forEach(function(k) {
        document.getElementById(k).onclick = function(e) {
            e.stopPropagation();
            show(cur - 1);
        };
    });
    ["gn", "ln"].forEach(function(k) {
        document.getElementById(k).onclick = function(e) {
            e.stopPropagation();
            show(cur + 1);
        };
    });
    if (p.images.length < 2) {
        thumbs.hidden = true;
        ["gp", "gn", "lp", "ln"].forEach(function(k) {
            document.getElementById(k).hidden = true;
        });
    }
    stage.onmousemove = function(e) {
        if (
            e.target.closest("button") ||
            !matchMedia("(hover: hover)").matches
        ) {
            main.style.transform = "";
            return;
        }
        var r = stage.getBoundingClientRect();
        main.style.transformOrigin =
            ((e.clientX - r.left) / r.width) * 100 +
            "% " +
            ((e.clientY - r.top) / r.height) * 100 +
            "%";
        main.style.transform = "scale(2)";
    };
    stage.onmouseleave = function() {
        main.style.transform = "";
    };
    stage.onclick = function() {
        light.classList.add("open");
    };
    document.getElementById("lx").onclick = function() {
        light.classList.remove("open");
    };
    light.onclick = function(e) {
        if (e.target === light) light.classList.remove("open");
    };
    document.addEventListener("keydown", function(e) {
        if (e.target.matches("input,select,textarea")) return;
        if (e.key === "ArrowLeft") show(cur - 1);
        if (e.key === "ArrowRight") show(cur + 1);
    });
    show(0);

    /* options */
    var form = document.getElementById("options");

    function picked(name) {
        var n = form.querySelector('input[name="' + name + '"]:checked');
        return n ? n.value : null;
    }

    function packages() {
        var s = picked("series");
        form.querySelector(".packs div").innerHTML = PACKAGES[s]
            .map(function(k, i) {
                return choice("pack", i, k[0], "", !i);
            })
            .join("");
    }

    function options() {
        var out = [],
            s = picked("series");
        if (picked("color")) out.push(picked("color"));
        if (p.sizes.length) {
            var i = +picked("size") || 0;
            out.push(
                (p.sizes[i].label ? p.sizes[i].label + " - " : "") +
                dim(p.sizes[i]),
            );
        }
        if (s) out.push(PACKAGES[s][+picked("pack")][0]);
        return out.join(", ");
    }

    function selection() {
        return {
            color: picked("color"),
            size: +picked("size") || 0,
            series: picked("series"),
            pack: +picked("pack") || 0,
        };
    }

    function showPrice() {
        var one = APP.price(p, selection()),
            n = qty();
        document.getElementById("price").textContent = APP.money(one);
        document.getElementById("chosen").textContent = [
                options(),
                one && n > 1 ? "Total for " + n + ": " + APP.money(one * n) : "",
            ]
            .filter(Boolean)
            .join(" | ");
    }

    function refresh() {
        if (p.sizes.length)
            document.getElementById("dim").textContent = dim(
                p.sizes[+picked("size") || 0],
            );
        var s = picked("series");
        if (s) {
            var k = PACKAGES[s][+picked("pack")];
            document.getElementById("packName").textContent =
                k[0] + " includes";
            document.getElementById("packList").innerHTML = k[1]
                .map(function(f) {
                    return "<li>" + f + "</li>";
                })
                .join("");
        }
        showPrice();
    }
    form.onchange = function(e) {
        if (e.target.name === "series") {
            packages();
            show(seriesPhoto(e.target.value));
        }
        refresh();
    };
    if (series.length) packages();

    document.getElementById("ptabs").onclick = function(e) {
        if (!e.target.dataset.t) return;
        this.querySelectorAll("button").forEach(function(b) {
            b.classList.toggle("on", b === e.target);
        });
        view.querySelectorAll(".panel").forEach(function(n, i) {
            n.classList.toggle("on", i === +e.target.dataset.t);
        });
    };
    var qtyBox = document.getElementById("qty");

    function qty() {
        return Math.min(999, Math.max(1, parseInt(qtyBox.value, 10) || 1));
    }
    qtyBox.oninput = showPrice;
    qtyBox.onchange = function() {
        qtyBox.value = qty();
        showPrice();
    };
    view.querySelectorAll("[data-step]").forEach(function(b) {
        b.onclick = function() {
            qtyBox.value = qty() + +b.dataset.step;
            qtyBox.value = qty();
            showPrice();
        };
    });
    refresh();
    document.getElementById("add").onclick = function() {
        APP.addToCart(p.id, options(), qty(), selection());
    };

    function enquiryText() {
        return (
            "Please share the price and details for " +
            p.name +
            (options() ? " (" + options() + ")" : "") +
            ", quantity " +
            qty() +
            "."
        );
    }
    document.getElementById("ask").onclick = function() {
        if (SITE.whatsapp)
            window.open(
                "https://wa.me/" +
                SITE.whatsapp +
                "?text=" +
                encodeURIComponent(enquiryText()),
                "_blank",
                "noopener",
            );
        else
            location.href =
            "mailto:" +
            SITE.email +
            "?subject=" +
            encodeURIComponent("Enquiry: " + p.name) +
            "&body=" +
            encodeURIComponent(enquiryText());
    };

    /* Contact Us side tab */
    document.getElementById("sideContact").onclick = function() {
        function field(label, name, type, req) {
            return (
                '<div class="field"><label>' +
                label +
                (req ? " *" : "") +
                '<input name="' +
                name +
                '" type="' +
                type +
                '"' +
                (req ? " required" : "") +
                "></label></div>"
            );
        }
        document.getElementById("modalBody").innerHTML =
            '<form id="popup"><h2>Contact Us</h2><div class="row2">' +
            field("Full Name", "Name", "text", true) +
            field("Phone Number", "Phone", "tel", true) +
            field("Email", "Email", "email", true) +
            field("City", "City", "text", true) +
            '</div><div class="field"><label>Remark<textarea name="Remark" rows="3"></textarea></label></div><button class="gold" type="submit">Send</button><p class="form-note" role="status"></p></form>';
        APP.bindForm(
            document.getElementById("popup"),
            "Enquiry: " + p.name,
            enquiryText,
        );
        document.getElementById("modal").classList.add("open");
    };

    var rel = peers.filter(function(x) {
        return x !== p && x.sub === p.sub;
    });
    rel = rel
        .concat(
            peers.filter(function(x) {
                return x !== p && x.sub !== p.sub;
            }),
        )
        .slice(0, 4);
    document.getElementById("related").innerHTML = rel
        .map(APP.card)
        .join("");
    document.getElementById("relatedBlock").hidden = !rel.length;
})();
</script>

</body>

</html>