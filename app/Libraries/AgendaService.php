<?php

namespace App\Libraries;

use App\Models\AgendamentoModel;
use App\Models\BloqueioHorarioModel;
use App\Models\HorarioFuncionamentoModel;

/**
 * Regras de negocio para calculo de horarios disponiveis para agendamento.
 */
class AgendaService
{
    protected HorarioFuncionamentoModel $horarioModel;
    protected BloqueioHorarioModel $bloqueioModel;
    protected AgendamentoModel $agendamentoModel;

    // Intervalo (em minutos) entre os horarios oferecidos ao cliente
    protected int $passoMinutos = 15;

    public function __construct()
    {
        $this->horarioModel     = new HorarioFuncionamentoModel();
        $this->bloqueioModel    = new BloqueioHorarioModel();
        $this->agendamentoModel = new AgendamentoModel();
    }

    /**
     * Retorna lista de horarios disponiveis (HH:MM) para uma data e duracao de servico.
     */
    public function horariosDisponiveis(string $data, int $duracaoMinutos): array
    {
        $timestamp = strtotime($data);
        if ($timestamp === false) {
            return [];
        }

        // Nao permite datas passadas
        $hoje = date('Y-m-d');
        if ($data < $hoje) {
            return [];
        }

        $diaSemana = (int) date('w', $timestamp);
        $funcionamento = $this->horarioModel->doDia($diaSemana);

        if (! $funcionamento || (int) $funcionamento['ativo'] !== 1) {
            return [];
        }

        // Verifica bloqueio de dia inteiro
        $bloqueios = $this->bloqueioModel->doDia($data);
        foreach ($bloqueios as $b) {
            if ((int) $b['dia_inteiro'] === 1) {
                return [];
            }
        }

        $inicioExpediente = strtotime($data . ' ' . $funcionamento['hora_inicio']);
        $fimExpediente    = strtotime($data . ' ' . $funcionamento['hora_fim']);

        $intervaloInicio = $funcionamento['intervalo_inicio'] ? strtotime($data . ' ' . $funcionamento['intervalo_inicio']) : null;
        $intervaloFim    = $funcionamento['intervalo_fim'] ? strtotime($data . ' ' . $funcionamento['intervalo_fim']) : null;

        $agendamentosDia = $this->agendamentoModel->doDia($data, 'cancelado');
        $ocupados = [];
        foreach ($agendamentosDia as $ag) {
            $ocupados[] = [
                'inicio' => strtotime($data . ' ' . $ag['hora_inicio']),
                'fim'    => strtotime($data . ' ' . $ag['hora_fim']),
            ];
        }
        foreach ($bloqueios as $b) {
            if ((int) $b['dia_inteiro'] !== 1 && $b['hora_inicio'] && $b['hora_fim']) {
                $ocupados[] = [
                    'inicio' => strtotime($data . ' ' . $b['hora_inicio']),
                    'fim'    => strtotime($data . ' ' . $b['hora_fim']),
                ];
            }
        }

        $duracaoSegundos = $duracaoMinutos * 60;
        $passoSegundos   = $this->passoMinutos * 60;

        $agora = time();
        $disponiveis = [];

        for ($slotInicio = $inicioExpediente; ($slotInicio + $duracaoSegundos) <= $fimExpediente; $slotInicio += $passoSegundos) {
            $slotFim = $slotInicio + $duracaoSegundos;

            // Nao oferece horario que ja passou (para o dia de hoje)
            if ($slotInicio < $agora) {
                continue;
            }

            // Bate com intervalo de almoco
            if ($intervaloInicio !== null && $intervaloFim !== null) {
                if ($slotInicio < $intervaloFim && $slotFim > $intervaloInicio) {
                    continue;
                }
            }

            // Bate com algum horario ja ocupado (agendamento ou bloqueio)
            $conflita = false;
            foreach ($ocupados as $o) {
                if ($slotInicio < $o['fim'] && $slotFim > $o['inicio']) {
                    $conflita = true;
                    break;
                }
            }
            if ($conflita) {
                continue;
            }

            $disponiveis[] = date('H:i', $slotInicio);
        }

        return $disponiveis;
    }

    public function diaEstaAberto(string $data): bool
    {
        $timestamp = strtotime($data);
        if ($timestamp === false) {
            return false;
        }
        $diaSemana = (int) date('w', $timestamp);
        $funcionamento = $this->horarioModel->doDia($diaSemana);
        if (! $funcionamento || (int) $funcionamento['ativo'] !== 1) {
            return false;
        }
        foreach ($this->bloqueioModel->doDia($data) as $b) {
            if ((int) $b['dia_inteiro'] === 1) {
                return false;
            }
        }
        return true;
    }
}
