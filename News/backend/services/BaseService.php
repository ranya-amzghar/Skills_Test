<?php

abstract class BaseService
{
    protected function validateNomLength(string $nom): void
    {
        if (mb_strlen($nom) < 4) {
            throw new InvalidArgumentException(
                "Le nom doit contenir au moins 4 caractères"
            );
        }
    }

    protected function validateRequired(array $fields): void
    {
        foreach ($fields as $field) {
            if ($field === '') {
                throw new InvalidArgumentException(
                    "Tous les champs sont obligatoires"
                );
            }
        }
    }
}
?>