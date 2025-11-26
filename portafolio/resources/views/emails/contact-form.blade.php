
<!DOCTYPE html>
<html>
<body>
    <h2>Nuevo mensaje de contacto desde tu portafolio</h2>
    
    <p><strong>Nombre:</strong> {{ $formData['name'] }}</p>
    <p><strong>Email:</strong> {{ $formData['email'] }}</p>
    <p><strong>Mensaje:</strong></p>
    <p>{{ $formData['message'] }}</p>
</body>
</html>