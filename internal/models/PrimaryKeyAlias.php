<?php
/**
 * internal/models/PrimaryKeyAlias.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models;

/**
 * @internal Read-only convenience alias; does not add a database column.
 * @property-read string|null $id The record's actual primary-key value.
 */
trait PrimaryKeyAlias
{
	public function getId()
	{
		return $this->getPrimaryKey();
	}
}
