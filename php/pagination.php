<head>
      <link rel="stylesheet" href="../css/pagination.css?v=<?php echo time(); ?>">
     <style>
    /* Scroll to Top Button Styles */
    #scrollBtn {
        position: fixed;
        bottom: 90px;  /* Changed from 30px to 80px - moves button higher */
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #ff9900ff 0%, #ff8400ff 100%);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        font-size: 20px;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
        z-index: 21;
    }

    #scrollBtn:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    #scrollBtn.show {
        display: flex;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Arrow icon */
    #scrollBtn::before {
        content: '↑';
        font-size: 24px;
        font-weight: bold;
    }
</style>

<!-- Scroll to Top Button -->
<button id="scrollBtn" title="Go to top"></button>

<script>
    const scrollBtn = document.getElementById('scrollBtn');

    // Show button when user scrolls down 1px
    window.onscroll = function() {
        if (document.body.scrollTop > 1 || document.documentElement.scrollTop > 1) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    };

    // Scroll to top smoothly when button is clicked
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>

<tr>
  <td colspan=6>
  <na class="pagination">

  <?php
  
$total_pages = ceil($total_records / $results_per_page);
$page = $current_page; 
?>


<ul class="pagination justify-content-center">
    <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php 
                echo http_build_query(array_merge(
                    $_GET,
                    ['page' => $page - 1]
                )); 
            ?>">Previous</a>
        </li>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
            <a class="page-link" href="?<?php 
                echo http_build_query(array_merge(
                    $_GET,
                    ['page' => $i]
                )); 
            ?>"><?= $i; ?></a>
        </li>
    <?php endfor; ?>

    <?php if ($page < $total_pages): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php 
                echo http_build_query(array_merge(
                    $_GET,
                    ['page' => $page + 1]
                )); 
            ?>">Next</a>
        </li>
    <?php endif; ?>
</ul>
        </nav>
  </td>
  
</tr>