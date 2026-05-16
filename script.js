document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-agendamento');

    // form.addEventListener('submit', (e) => {
    //     // Previne o recarregamento padrão da página ao enviar o form
    //     e.preventDefault();

    //     // Coleta os dados dos inputs
    //     const nome = document.getElementById('nome').value;
    //     const email = document.getElementById('email').value;
    //     const assunto = document.getElementById('assunto').value;
    //     const mensagem = document.getElementById('mensagem').value;

    //     // Exibe os dados no console (útil para seu debugging)
    //     console.log("--- Nova Solicitação de Consulta ---");
    //     console.log(`Nome: ${nome}`);
    //     console.log(`Email: ${email}`);
    //     console.log(`Assunto: ${assunto}`);
    //     console.log(`Mensagem: ${mensagem}`);

    //     // Feedback visual para o usuário
    //     alert(`Obrigado, ${nome}! Sua solicitação para ${assunto} foi recebida com sucesso. Em breve entraremos em contato.`);

    //     // Limpa o formulário
    //     form.reset();
    // });

    // Efeito de rolagem suave para os links do menu
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});