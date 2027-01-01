$(document).ready(function() 
{
    let userId = $("input[name='userId']").val();

    $('#file-upload-button').on('change', function() 
    {
        var fileName = $(this).val().split('\\').pop(); // Получаем имя файла без пути
        $(this).next('.custom-file-upload').find('.upload-text').text(fileName);
    });

    $('#messageForm').submit(function(e) 
    {
        e.preventDefault();

        var formData = new FormData(this);

        // Проверяем наличие хотя бы одного поля (сообщения или файла)
        if (!formData.get('message') && !formData.get('uploadedFile')) 
        {
            alert('Вы должны ввести сообщение или выбрать файл.');
            return;
        }

        $.ajax(
        {
            type: 'POST',
            url: 'send_admin_message.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) 
            {
                $('#message').val('');
                $('#file-upload-button').val('');
                fetchMessages();
            },
            error: function(xhr, status, error) 
            {
                console.error('Ошибка:', status, error);
                alert('Произошла ошибка при отправке сообщения.');
            }
        });
    }); 

    function fetchMessages() 
    {
        $.ajax(
        {
            url: 'messages.php',
            method: 'GET',
            data: { userId: userId },
            dataType: 'json',
            success: function(data) 
            {
                console.log('Полученные данные:', data); // Отладочный вывод данных

                $('#messagesContainer').empty(); // Очищаем блок сообщений

                if (data.length === 0) 
                {
                    $('#messagesContainer').append('<p class="message-text">Сообщений нет</p>');
                }

                $.each(data, function(index, message) 
                {
                    var sender = message['Тип отправителя'] === 'user' ? userLogin + ':' : 'Вы:';
                    var senderClass = message['Тип отправителя'] === 'user' ? 'user-sender' : 'admin-sender';
                    var messageHtml = '<div class="message">' +
                                      '<span class="message-sender ' + senderClass + '">' + sender + '</span>' +
                                      '<span class="message-date">' + message['Дата'] + '</span>' +
                                      '<p class="message-text">' + htmlspecialchars(message['Сообщение']) + '</p>';

                    if (message['Файл переписки']) 
                    {
                        var fileName = message['Файл переписки'];
                        var fileExtension = fileName.split('.').pop().toLowerCase();
                        var fileUrl = '../uploaded_files/' + fileName;

                        if (['jpeg', 'jpg', 'bmp'].includes(fileExtension)) 
                        {
                            messageHtml += '<a class="underline" href="' + fileUrl + '" target="_blank">Просмотр изображения</a>';
                        } 
                        else if (fileExtension === 'pdf') 
                        {
                            messageHtml += '<a class="underline" href="' + fileUrl + '" target="_blank">Открыть PDF</a>';
                        }
                    }

                    messageHtml += '<span class="message-date">' +
                                   '<a href="deleteMessage.php?id=' + message['Код сообщения'] + '" title="Удалить"><i class="fa-solid fa-trash"></i></a>' +
                                   '</span>' +
                                   '</div>';

                    $('#messagesContainer').append(messageHtml);
                });
            },
            error: function(xhr, status, error) 
            {
                console.error('Ошибка:', status, error);
                alert('Произошла ошибка при загрузке сообщений.');
            }
        });
    }

    // Обновляем сообщения каждые 5 секунд
    setInterval(fetchMessages, 5000);

    // Загружаем сообщения при загрузке страницы
    fetchMessages();

    function htmlspecialchars(str) 
    {
        return str.replace(/&/g, '&amp;')
                  .replace(/</g, '&lt;')
                  .replace(/>/g, '&gt;')
                  .replace(/"/g, '&quot;')
                  .replace(/'/g, '&#039;');
    }
});


