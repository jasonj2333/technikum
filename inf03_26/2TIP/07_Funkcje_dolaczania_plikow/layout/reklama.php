<hr>
<aside>
    <?php 
        $haslaReklamowe = [
            "Jakość, na którą zasługujesz każdego dnia.",
            "Twoje potrzeby, nasze rozwiązania.",
            "Odkryj nowy wymiar codziennego komfortu.",
            "Więcej możliwości w zasięgu Twojej ręki.",
            "Zaufaj doświadczeniu, postaw na przyszłość.",
            "Zmieniamy standardy, tworzymy inspiracje.",
            "Twój sukces zaczyna się właśnie tutaj.",
            "Prosto, szybko i zawsze niezawodnie.",
            "Poczuj różnicę od pierwszego użycia.",
            "Zaprojektowane z myślą o Tobie."
        ];
        $nr = rand(0, 9);
    ?>
    <h2>Reklama</h2>
    <p><?php echo $haslaReklamowe[$nr] ?></p>
</aside>
<hr>