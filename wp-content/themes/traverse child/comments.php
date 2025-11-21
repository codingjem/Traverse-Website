<?php
// Check if comments are open or if there are comments to display
if (comments_open() || get_comments_number()) :
    // Start the comments container
?>
<div id="comments">
    <?php
        // Display comments
        $comments = get_comments(
            array(
                'status' => 'approve',
                'post_id' => get_the_ID(),
                'number' => '5',
                'avatar_size' => 74,
            )
        );

        // Comments Loop
        if ($comments) :
            foreach ($comments as $comment) :
    ?>
                <div class="comment">
                    <div class="comment-avatar">
                        <?php echo get_avatar($comment->comment_author_email); ?>
                    </div>
                    <div class="comment-content">
                        <p class="comment-author">
                            <?php echo $comment->comment_author; ?>
                        </p>
                        <p class="comment-text">
                            <?php echo $comment->comment_content; ?>
                        </p>
                    </div>
                </div>
    <?php
            endforeach;
        else : 
    ?>
        <p class="comment-text-not-found">No comments found. Be the first to comment!</p>
    <?php
        endif;
    // Display comment form
        comment_form();
    ?>
</div>
<?php 
endif; 
?>