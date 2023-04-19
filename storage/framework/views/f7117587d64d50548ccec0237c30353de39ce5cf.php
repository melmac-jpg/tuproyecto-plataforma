<table>
    <tr>
        <th>Nombre</th>
        <td> <?php echo $_name_project ?> </td>
    </tr>
    <?php if(isset($_nit)): ?>
        <tr>
            <th>NIT</th>
            <td> <?php echo $_nit ?> </td>
        </tr>
   
    <?php endif; ?>
    <tr>
        <th>Ciudad</th>
        <td> <?php echo $_city ?> </td>
    </tr>
    <tr>
        <th>Macrosector-Microsector</th>
        <td> <?php echo $_category_name ?> </td>
    </tr>
    <?php if(isset($_nit)): ?>
        <tr>
            <th>Fecha de constitución</th>
            <td> <?php echo $_date_init_project ?> </td>
        </tr>
    <?php endif; ?>
    <tr>
        <th>Página web</th>
        <td> <?php echo $_web ?> </td>
    </tr>
    <tr>
        <th>Correos de contacto</th>
        <td> <?php echo $_emails_contacts ?> </td>
    </tr>
    <tr>
        <th>Descripción del proyecto</th>
        <td> <?php echo $_project_description ?> </td>
    </tr>
</table>