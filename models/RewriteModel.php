<?php
/**
 * Super Arfooo - anciennes adresses redirigées vers les nouvelles
 *
 * Réécrit en novembre 2026.
 */
class RewriteModel extends Model
{
    protected $primaryKey = "originalUrl";
}

class RewriteRecord extends ModelRecord
{
}
