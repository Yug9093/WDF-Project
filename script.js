document.addEventListener("DOMContentLoaded", () => {
        const faqData = [
        { question:"What payment methods do you accept?", answer: "We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and HP Store gift cards." },
        { question:"What is your return policy?", answer: "We offer a 30-day return policy on most products. Please visit our Support page for more details on how to initiate a return." },
        { question:"How can I track my order?", answer: "Once your order has shipped, you will receive an email with a tracking number. You can use this number on the carrier's website to track your package." },
        { question:"Do you offer technical support?", answer: "Yes, we offer technical support for all HP products. Please visit our Support page to get help from our support team. "},
        { question:"What happens if you received a defective item?", answer: "For help in identifying the problem and getting you up and running, please call HP Technical Support . For specific technical support numbers, please visit our Support Page"}];

        const faqContainer = document.getElementById("faq-section");
        faqData.forEach((item) => 
            {
                const faqItem = document.createElement("div");``
                faqItem.classList.add("faq-item");
                const question = document.createElement("div");
                question.classList.add("faq-question");
                question.textContent = item.question;
                const answer = document.createElement("div");
                answer.classList.add("faq-answer");
                answer.textContent =item.answer;
                question.addEventListener("click", () => 
                    {
                        answer.style.display = answer.style.display === "block" ? "none" : "block";
                    });
                faqItem.appendChild(question);
                faqItem.appendChild(answer);
                faqContainer.appendChild(faqItem);
            });
        });