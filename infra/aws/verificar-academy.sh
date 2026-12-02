#!/usr/bin/env bash
# Prueba qué controles de aseguramiento de cuenta permite AWS Academy Learner Lab (pauta punto 3).
# No deja nada creado: lo que logra crear lo borra al tiro. Sacar captura de la salida como evidencia.
set -uo pipefail
REGION="${AWS_REGION:-us-east-1}"
CUENTA=$(aws sts get-caller-identity --query Account --output text)
echo "== Identidad con la que trabaja el lab"
aws sts get-caller-identity --output table
res() { printf '%-48s %s\n' "$1" "$2"; }
echo
echo "== Pruebas de permisos ($(date '+%F %T'))"

out=$(aws iam get-account-summary --query 'SummaryMap.AccountMFAEnabled' --output text 2>&1) \
  && res "MFA en cuenta root (AccountMFAEnabled)" "valor: $out" \
  || res "Consultar MFA de la cuenta root" "DENEGADO: ${out:0:110}"

if out=$(aws iam create-user --user-name darsr-g13-prueba 2>&1); then
  res "Crear usuario IAM" "PERMITIDO (se borra)"; aws iam delete-user --user-name darsr-g13-prueba
else res "Crear usuario IAM" "DENEGADO: ${out:0:110}"; fi

out=$(aws budgets describe-budgets --account-id "$CUENTA" 2>&1) \
  && res "Leer AWS Budgets" "PERMITIDO" || res "Leer AWS Budgets" "DENEGADO: ${out:0:110}"
if out=$(aws budgets create-budget --account-id "$CUENTA" --budget \
  '{"BudgetName":"darsr-g13-prueba","BudgetLimit":{"Amount":"5","Unit":"USD"},"TimeUnit":"MONTHLY","BudgetType":"COST"}' 2>&1); then
  res "Crear presupuesto AWS Budgets" "PERMITIDO (se borra)"
  aws budgets delete-budget --account-id "$CUENTA" --budget-name darsr-g13-prueba
else res "Crear presupuesto AWS Budgets" "DENEGADO: ${out:0:110}"; fi

out=$(aws cloudtrail describe-trails --region "$REGION" --query 'length(trailList)' --output text 2>&1) \
  && res "Leer CloudTrail (trails existentes)" "PERMITIDO ($out trails)" || res "Leer CloudTrail" "DENEGADO: ${out:0:110}"
out=$(aws cloudtrail lookup-events --region "$REGION" --max-results 1 --query 'length(Events)' --output text 2>&1) \
  && res "Historial de eventos CloudTrail (90 días)" "PERMITIDO" || res "Historial de eventos CloudTrail" "DENEGADO: ${out:0:110}"

out=$(aws ec2 get-ebs-encryption-by-default --region "$REGION" --query EbsEncryptionByDefault --output text 2>&1) \
  && res "EBS cifrado por defecto (estado)" "valor: $out" || res "EBS cifrado por defecto" "DENEGADO: ${out:0:110}"
out=$(aws kms describe-key --region "$REGION" --key-id alias/aws/ebs --query KeyMetadata.KeyState --output text 2>&1) \
  && res "Llave KMS aws/ebs (cifrado de volúmenes)" "PERMITIDO ($out)" || res "Llave KMS aws/ebs" "DENEGADO: ${out:0:110}"
out=$(aws ec2 describe-key-pairs --region "$REGION" --key-names vockey --query 'KeyPairs[0].KeyName' --output text 2>&1) \
  && res "Par de llaves vockey (SSH)" "existe" || res "Par de llaves vockey" "NO: ${out:0:110}"
echo
echo "Lo DENEGADO se documenta en el sistema como restricción de AWS Academy con su control compensatorio."
