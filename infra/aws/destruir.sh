#!/usr/bin/env bash
# Elimina todo lo creado por desplegar.sh (tienda y CloudTrail).
set -euo pipefail
cd "$(dirname "$0")"
REGION="${AWS_REGION:-us-east-1}"
read -r -p "Esto BORRA la tienda del grupo 13 en AWS (EC2, VPC, datos). Escribe 'borrar' para seguir: " ok
[[ "$ok" == borrar ]] || { echo "Cancelado."; exit 1; }
if aws cloudformation describe-stacks --region "$REGION" --stack-name darsr-g13-trail >/dev/null 2>&1; then
  B=$(aws cloudformation describe-stacks --region "$REGION" --stack-name darsr-g13-trail \
      --query "Stacks[0].Outputs[?OutputKey=='BucketTrail'].OutputValue" --output text)
  [[ -n "$B" && "$B" != None ]] && aws s3 rm "s3://$B" --recursive --region "$REGION" || true
  aws cloudformation delete-stack --region "$REGION" --stack-name darsr-g13-trail
  aws cloudformation wait stack-delete-complete --region "$REGION" --stack-name darsr-g13-trail || true
fi
aws cloudformation delete-stack --region "$REGION" --stack-name darsr-g13
echo "Borrando (~3-5 min)..."
aws cloudformation wait stack-delete-complete --region "$REGION" --stack-name darsr-g13
rm -f salida.env trail.err
echo "Listo: no quedan recursos del grupo 13."
