<?php
        
        $userId = null;
        $isSaved = false;
        
        if (isLoggedIn()) {
            $userId = $_SESSION['auth_publisher']['publisher_id'];
            $adId = $each_category_id;
            $adType = $mgcategory; // Change based on your ad type
            $isSaved = isAdSaved($userId, $adId, $adType);
        }

        $current_url = "http://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
        $category_code = preg_match('/\/php\/(.+?)_ad\.php/', $current_url, $match) ? $match[1] : '';

        ?>

        <div class="save-ad-container">
                <span>
                    <?php if (isLoggedIn()): ?>
                    <button class="save-btn <?= isLoggedIn() && $isSaved ? 'saved' : '' ?>" 
                    id="saveAdBtn"
                    <?= !isLoggedIn() ? 'onclick="redirectToLogin()"' : '' ?>>
                <i class="bx <?= isLoggedIn() && $isSaved ? 'bxs-bookmark' : 'bx-bookmark' ?>"></i>
                        <?= $isSaved ? 'Ad Saved' : 'Save Ad' ?>
                    <?php else: ?>
                        <button class="login-trigger-btn" id="openModalBtn">
                              <i class="fa-regular fa-bookmark"></i> Save Ad
                        </button>
                        <?php include_once('duplilogin.php'); ?>
                    <?php endif; ?>
                </span>
            </button>
          <div class="share-wrapper">
            <button class="share-button" onclick="toggleShareBox()">
              <i class="fa-solid fa-share" id="shareicon"></i></button>
               
               <div class="share-box" id="shareBox">
                 <div class="share-header">
                   Share This Ad
                   <button class="close-share" onclick="closeShareBox()">×</button>
               </div>

            <div class="share-links">
               <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode("https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fa-brands fa-facebook"></i>Facebook</a>
               <a href="https://wa.me/?text=<?php echo urlencode('Check this out: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fa-brands fa-square-whatsapp"></i>  WhatsApp</a>
            
              <a href="#" onclick="copyToClipboard(); return false;">🔗 Copy Link</a>

            </div>
          </div>
         </div>
    </div>
        
        <?php
        include('saveadjs.php');
        ?>

<div class="buttonline">
        <!-- Button to open the form -->
    <div class="openbutton">
        
       <button class="open-button" onclick="openForm()" lang="si">Have a Question?</button>
        <!-- The Popup Form -->
        <div class="form-popup" id="contactForm">
         
          <h2>Customer Inquiry</h2>
              <form id="popupForm" method="POST" onsubmit="submitEnquiry(event)">
                  <input type="hidden" name="category" value="<?= $admsgcategory ?>" required />
                  <input type="hidden" name="each_category_id" value="<?= ($each_category_id) ?>" required />
              
                  <input type="text" name="name" placeholder="Your Name" required />
                  <input type="email" name="email" placeholder="Your Email" required />
                  <input type="tel" name="phone_number" placeholder="Your Phone Number" required />
                  <input type="text" name="topic" placeholder="Topic" required />
                  <textarea name="message" placeholder="Your Message" required></textarea>
              
                  <button type="submit" class="btn">Send Message</button>
                  <button type="button" class="btn close-btn" onclick="closeForm()">Close</button>
              </form>
        </div>
    </div>
          <!-- Messaging System -->
      <div class="messaging-container">
        <?php if (isLoggedIn()): ?>
          <button class="message-btn <?= isLoggedIn() ? 'logged-in' : '' ?>" 
                  id="messageBtn"
                  <?= !isLoggedIn() ? 'onclick="redirectToLogin()"' : 'onclick="toggleMessageBox()"' ?>>
              <i class='bx bx-message-dots'></i>
              <span>
                      Message Publisher
                  <?php else: ?>
                       <button class="login-trigger-btn" id="openmsgModalBtn">
                              <i class="fa-regular fa-bookmark"></i> Message With Publisher
                        </button>
                        <?php include_once('duplilogin.php'); ?>
                  <?php endif; ?>
              </span>
          </button>
      
          <?php if (isLoggedIn()): ?>
          <div class="message-box" id="messageBox">
              <div class="message-header">
                  <h4>Message with <?= ($rowData['publisher_name']) ?></h4>
                  <button class="close-message" onclick="closeMessageBox()">×</button>
              </div>
              
              <div class="message-conversation" id="messageConversation">
                  <!-- Messages will be loaded here -->
                  <div class="loading-messages">Loading messages...</div>
              </div>
              
              <div class="message-input-container">
                  <form id="messageForm" onsubmit="sendMessage(event)">
                      <input type="hidden" name="receiver_id" value="<?= $rowData['publisher_id'] ?>">
                      <input type="hidden" name="name" value="<?= !empty($rowData['name']) ? $rowData['name'] : '' ?>">
                      <input type="hidden" name="ad_id" value="<?= $each_category_id ?>">
                      <input type="hidden" name="category" value="<?= $mgcategory ?>">
                      <input type="hidden" name="category_code" value="<?= $category_code ?>">
                      
                      <div class="input-group">
                          <textarea 
                              name="message" 
                              placeholder="Type your message..." 
                              required
                              maxlength="1000"
                              oninput="adjustTextareaHeight(this)"
                          ></textarea>
                          <button type="submit" class="send-btn">
                              <i class='bx bx-send'></i>
                          </button>
                      </div>
                      <div class="char-count"><span id="charCount">0</span>/1000</div>
                  </form>
              </div>
          </div>
          <?php endif; ?>
      </div>
      
      <script>
           function toggleMessageBox() {
               const messageBox = document.getElementById('messageBox');
               const isVisible = messageBox.style.display === 'block';
               
               if (!isVisible) {
                   loadMessages();
                   messageBox.style.display = 'block';
               } else {
                   messageBox.style.display = 'none';
               }
           }
           
           function closeMessageBox() {
               document.getElementById('messageBox').style.display = 'none';
           }
           
           function loadMessages() {
               const conversation = document.getElementById('messageConversation');
               conversation.innerHTML = '<div class="loading-messages">Loading messages...</div>';
               
               $.ajax({
                   url: 'admin/load_messages.php',
                   type: 'GET',
                   data: {
                       ad_id: '<?= $each_category_id ?>',
                       category:'<?= $admsgcategory ?>' ,
                       receiver_id: <?= $rowData['publisher_id'] ?>
                   },
                   success: function(response) {
                       conversation.innerHTML = response;
                       conversation.scrollTop = conversation.scrollHeight;
                   },
                   error: function() {
                       conversation.innerHTML = '<div class="error-message">Failed to load messages</div>';
                   }
               });
           }
           
           function sendMessage(event) {
               event.preventDefault();
               
               const form = event.target;
               const formData = new FormData(form);
               const sendBtn = form.querySelector('.send-btn');
               const textarea = form.querySelector('textarea');
               
               sendBtn.disabled = true;
               sendBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i>';
               
               $.ajax({
                   url: 'send_message.php',
                   type: 'POST',
                   data: formData,
                   processData: false,
                   contentType: false,
                   success: function(response) {
                       const result = JSON.parse(response);
                       if (result.success) {
                           textarea.value = '';
                           document.getElementById('charCount').textContent = '0';
                           adjustTextareaHeight(textarea);
                           loadMessages();
                       } else {
                           alert(result.message);
                       }
                   },
                   error: function() {
                       alert('Failed to send message');
                   },
                   complete: function() {
                       sendBtn.disabled = false;
                       sendBtn.innerHTML = '<i class="bx bx-send"></i>';
                   }
               });
           }
           
           function adjustTextareaHeight(textarea) {
               textarea.style.height = 'auto';
               textarea.style.height = (textarea.scrollHeight) + 'px';
               document.getElementById('charCount').textContent = textarea.value.length;
           }
           
           // Auto-load messages every 30 seconds when message box is open
           setInterval(() => {
               const messageBox = document.getElementById('messageBox');
               if (messageBox && messageBox.style.display === 'block') {
                   loadMessages();
               }
           }, 30000);
      </script>

</div>