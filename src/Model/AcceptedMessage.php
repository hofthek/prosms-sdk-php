<?php

declare(strict_types=1);

namespace ProSms\Model;

/**
 * Message accepté par `POST /v1/sms` ou `/v1/sms/batch` (statut `queued`).
 */
final class AcceptedMessage
{
    public function __construct(
        public readonly string $id,
        /** Numéro normalisé (E.164). */
        public readonly string $to,
        public readonly string $status,
        public readonly int $segments,
        /**
         * Opérateur du destinataire dans son pays (`orange`, `mtn`, `moov` en Côte d'Ivoire ; `yas`, `expresso`… ailleurs),
         * `international` ou `unknown`. Liste ouverte : une valeur inconnue est conservée telle quelle.
         */
        public readonly ?string $carrier,
        public readonly ?string $reference,
        /** Pays du destinataire, code ISO 3166-1 alpha-2 (`CI`, `SN`…) ; null si l'API ne le renvoie pas. */
        public readonly ?string $country = null,
    ) {
    }

    /**
     * @internal
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            to: Data::string($data, 'to'),
            status: Data::string($data, 'status'),
            segments: Data::int($data, 'segments'),
            carrier: Data::nullableString($data, 'carrier'),
            country: Data::nullableString($data, 'country'),
            reference: Data::nullableString($data, 'reference'),
        );
    }
}
