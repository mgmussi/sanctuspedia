<?php 
include 'includes/header_index.php';
?>
    
    <div class="lfiltros">
        <!--<p>Filtros<p>-->
        <form>
            <div class="linput">
                <label for="order-select">Ordenar por:</label>
                <select name="order-select" id="order-select">
                    <option value="favoritos">Favoritos</option>
                    <option value="nome">Nome</option>
                    <option value="data-nascimento">Data de Nascimento</option>
                    <option value="data-morte">Data de Morte</option>
                    <option value="data-canonização">Data de Canonização</option>
                </select>
            </div>

            <div class="linput">
                <label for="date-type-select">Ordenar por:</label>
                <select name="date-type-select" id="date-type-select">
                    <option value="nascimento">Nascimento</option>
                    <option value="morte">Morte</option>
                    <option value="canonizacao">Canonização</option>
                    <option value="data-morte">Data de Morte</option>
                    <option value="data-canonização">Data de Canonização</option>
                </select>
            </div>

            <div class="linput">
                <label for="menor-range-data">Data Inicial:</label>
                <input type="date" id="menor-range-data"/>
            </div>

            <div class="linput">
                <label for="maior-range-data">Data Final:</label>
                <input type="date" id="maior-range-data"/>
            </div>


        </form>
    </div>


    <div id="lista">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                    <th>Nome</th>
                    <th>Data de Nascimento</th>
                    <th>Local de Nascimento</th>
                    <th>Data de Morte</th>
                    <th>Local de Morte</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>#1</th>
                    <td><div><img src="assets/img/Padre_Pio.jpg"></div></td> <!--image-->
                    <td>Padre Pio</td>
                    <td>25/05/1887</td>
                    <td>Itália</td>
                    <td>23/09/1968</td>
                    <td>Itália</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
                <tr>
                    <th>#2</th>
                    <td><div><img src="assets/img/Luis_Martin.jpg"></div></td> <!--image-->
                    <td>Luís Martin</td>
                    <td>22/08/1823</td>
                    <td>França</td>
                    <td>29/07/1894</td>
                    <td>Fança</td>
                </tr>
            </tbody>
        </table>
    </div>


<?php
include 'includes/footer.php';
?>