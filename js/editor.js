const txtNota = document.getElementById('txtNota').value;

const paragrafoArray = txtNota.split("[[break]]");

// Cria a estrutura de dados para o Editor.js com um bloco para cada parágrafo
const notaSalva = {
  blocks: paragrafoArray.map(texto => ({
    type: "paragraph",
    data: {
      text: texto.trim() // Remove espaços extras ao redor de cada parágrafo
    }
  }))
};

// Inicializando o Editor.js
const editor = new EditorJS({
  holder: 'editorjs', // ID do container onde o editor será renderizado
  placeholder: 'Comece a escrever aqui...',
  tools: {
    header: Header, // Ferramenta para cabeçalhos
    paragraph: Paragraph, // Ferramenta para parágrafos
  },
  autofocus: true, // Cursor aparece automaticamente no editor
  data: notaSalva, // Aqui é onde você define o conteúdo inicial do editor
  onReady: () => {
    console.log('Editor.js está pronto!');
  },
  onChange: () => {
    console.log('Conteúdo alterado!');

    editor.save().then((outputData) => {
      console.log('Article data: ', outputData)
      var saida = outputData;
      var blocos = saida.blocks;
      console.log('Blocos: ', blocos)
      var text = "";
      for (let i in blocos) {
        text += blocos[i].data.text + "[[break]]"
      }
      console.log(text);
      document.getElementById("txtNota").value = text;
    }).catch((error) => {
      console.log('Saving failed: ', error)
    });
  },
});
