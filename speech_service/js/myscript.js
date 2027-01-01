function showOptions(selectedVoice) {
  // Скрыть все подпункты
  document.querySelectorAll('.sub-options').forEach(option => {
      option.style.display = 'none';
  });

  // Показать подпункты для выбранного голоса
  document.getElementById(selectedVoice + '-options').style.display = 'block';

  // Сбросить все радио-кнопки эмоций
  document.querySelectorAll('input[name$="Emotion"]').forEach(emotion => {
      emotion.checked = false;
  });

  // Выбрать нейтральную эмоцию по умолчанию для выбранного голоса
  document.getElementById(selectedVoice + '-neutral').checked = true;

  // Показать аудио для нейтральной эмоции по умолчанию
  showAudio(selectedVoice + '-neutral-audio');
}

function showAudio(audioId) {
  // Скрыть все аудиоплееры
  document.querySelectorAll('audio').forEach(audio => {
      audio.style.display = 'none';
  });

  // Показать выбранный аудиоплеер
  document.getElementById(audioId).style.display = 'block';
}

// Показать подпункты для выбранного голоса при загрузке страницы
window.onload = function() {
  document.querySelector('input[name="selectedVoice"]:checked').onchange();
};

document.addEventListener('DOMContentLoaded', function() {
  const slider = document.getElementById('slider');
  const sliderValue = document.getElementById('slider-value');

  slider.addEventListener('input', function() {
      sliderValue.textContent = slider.value;
  });
});

document.addEventListener('DOMContentLoaded', function() {
  const buttons = document.querySelectorAll('.insert-btn');
  const textareas = [
      document.getElementById('myTextareaForAuthorized'),
      document.getElementById('myTextarea')
  ];

  buttons.forEach(button => {
      button.addEventListener('click', function(event) {
          event.preventDefault();  // предотвращает двойное срабатывание события
          const symbol = this.getAttribute('data-symbol');

          textareas.forEach(textarea => {
              if (textarea) {
                  insertAtCursor(textarea, symbol);
              }
          });
      });
  });

  function insertAtCursor(myField, myValue) {
      if (document.selection) {
          myField.focus();
          const sel = document.selection.createRange();
          sel.text = myValue;
      } else if (myField.selectionStart || myField.selectionStart === 0) {
          const startPos = myField.selectionStart;
          const endPos = myField.selectionEnd;
          myField.value = myField.value.substring(0, startPos)
              + myValue
              + myField.value.substring(endPos, myField.value.length);
          myField.selectionStart = startPos + myValue.length;
          myField.selectionEnd = startPos + myValue.length;
      } else {
          myField.value += myValue;
      }
      myField.focus();  // возвращаем фокус в поле textarea после вставки
  }
});



document.addEventListener('DOMContentLoaded', function() 
{
    const myTextarea = document.getElementById("myTextarea");
    const charCount = document.getElementById("charCount");
    const maxLength = 100;
    let timeout = null;

    myTextarea.addEventListener("input", function() 
    {
        const currentLength = this.value.length;
        const remainingChars = maxLength - currentLength;

        // Мгновенное срабатывание ограничения на количество символов
        if (remainingChars >= 0) 
        {
            charCount.textContent = `Осталось ${remainingChars}`;
        } 
        else 
        {
            this.value = this.value.slice(0, maxLength); // Обрезаем текст
            charCount.textContent = "Достигнут лимит символов";
        }

        // Очищаем предыдущий таймаут
        clearTimeout(timeout);
        // Устанавливаем новый таймаут для удаления лишних пробелов
        timeout = setTimeout(() => {
            this.value = this.value.replace(/\s+/g, ' ').trim();
            const updatedRemainingChars = maxLength - this.value.length;
            charCount.textContent = `Осталось ${updatedRemainingChars}`;
        }, 500); // Устанавливаем задержку в 1 секунду
    });
});
