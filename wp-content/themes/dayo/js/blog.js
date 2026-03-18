jQuery(document).ready(function($){
    function loadPosts(data, callback) {
        data.action = 'category_posts';
        data.category = data.category || 'all';
        $('#all .row').addClass('blurred');
        $.ajax({
            url: dayoajax.url,
            data,
            type: 'post',
            dataType: 'json',
            success: function(json) {
                callback && callback(json);
            },
            complete: function () {
                $('#all .row').removeClass('blurred');
            }
        });
    }

    function updatePosts(json) {
        let html = buildPosts(json);
        $('#all .row').html(html);
        enableMore(json);
    }

    function buildPosts(json) {
        let html = '';
        $.each(json.posts, function (index, post) {
            let categories = '';
            $.each(post.categories, function (i, cat) {
                categories += cat + ', ';
            });
            categories = categories.replace(/(^ ,)|(, $)/g, "")
            html += '<div class="col-lg-4 col-md-6 col-12">\n' +
                '    <a class="blog_page_item" href="' + post.link + '">\n' +
                '       <div class="blog_page_item_img"><img src="\n' +
                '           ' + post.image + '\n' +
                '        " alt="" /></div>\n' +
                '       <div class="blog_page_item_info">\n' +
                '           <div class="blog_page_h3 type_four">' + categories + '</div>\n' +
                '           <div class="blog_page_h4" title="'+ post.title +'">' + post.title + '</div>\n' +
                '           <div class="blog_page_item_text">' + post.excerpt + '</div>\n' +
                '       </div>\n' +
                '   </a>\n' +
                '</div>';
        });

        return html;
    }

    function addPosts(json) {
        let html = buildPosts(json);
        $('#all .row').append(html);
        enableMore(json);
    }

    function enableMore(json) {
        if (json.next) {
            $('#all .read_more').show();
        } else {
            $('#all .read_more').hide();
        }
    }

    $('#blog_page_tab li').on('click', function (e) {
        e.preventDefault();
        let  target = $(e.currentTarget);
        let  target_a = target.find('a');
        let category = target_a.data('category');
        loadPosts({category}, function (json) {
            updatePosts(json);
            $('#blog_page_tab li a').removeClass('active');
            target_a.addClass('active');
            let url = (category == 'all') ? location.pathname : location.pathname + '?category='+category;
            history.pushState({category}, '', url)
        });
    });
    $('#all .read_more').on('click', function (e) {
        e.preventDefault();
        let  target = $('#blog_page_tab li a.active');
        let category = target.data('category');
        let offset = $('#all  .row .blog_page_item').length;
        loadPosts({category, offset}, function (json) {
            addPosts(json);
        });
    });
    if (dayoajax.category) {
        loadPosts({category: dayoajax.category}, function (json) {
            updatePosts(json);
            $('#blog_page_tab li a').removeClass('active');
            $('#' + dayoajax.category + '-tab').addClass('active');
        });
    }

    $(".blog-side-panel-title a").click(function(e) {
        e.preventDefault();
        let offset = $('.blog_page_resources').offset();
        $('html, body').animate({scrollTop: offset.top}, 'slow');
    })
})