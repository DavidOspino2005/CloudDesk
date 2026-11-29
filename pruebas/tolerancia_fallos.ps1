Clear-Host

$url = "http://clouddesk-alb-2121637974.us-east-1.elb.amazonaws.com/health.php"

Write-Host "============================================" -ForegroundColor Cyan
Write-Host " CLOUDDESK - PRUEBA DE TOLERANCIA A FALLOS" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan

Write-Host "Escenario: servidor PHP 01 fuera de servicio."
Write-Host "Verificar previamente su estado Unhealthy."
Write-Host ""

$resultados = 1..12 | ForEach-Object {
    try {
        $r = Invoke-RestMethod -Uri $url -TimeoutSec 10

        if ($r.status -ne "healthy" -or $r.database -ne "connected") {
            throw "Servicio no saludable"
        }

        Write-Host "Solicitud $_ | $($r.server) | $($r.status) | BD: $($r.database)" -ForegroundColor Green
        $r
    }
    catch {
        Write-Host "Solicitud $_ | ERROR" -ForegroundColor Red
    }

    Start-Sleep -Milliseconds 500
}

Write-Host "`nRESUMEN DE DISTRIBUCION" -ForegroundColor Cyan

$resultados | Group-Object server |
Select-Object Name, Count |
Format-Table -AutoSize

$exitosas = @($resultados).Count
$errores = 12 - $exitosas

Write-Host "Solicitudes totales: 12"
Write-Host "Solicitudes exitosas: $exitosas"
Write-Host "Errores: $errores"
Write-Host "Tasa de exito: $([math]::Round(($exitosas / 12) * 100, 2))%"