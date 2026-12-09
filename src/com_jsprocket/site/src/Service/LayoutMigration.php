<?php
/**
 * @package JSprocket
 * @copyright (C) 2026 Ewando LLC
 * @license GNU General Public License version 2 or later
 */
declare(strict_types=1);

namespace JoomlaPlates\Component\JSprocket\Site\Service;

\defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;

/** Package upgrade migrations that retain the widget's identity and attached module. */
final class LayoutMigration
{
    public static function offsetCards(DatabaseInterface $db): int
    {
        $rows = $db->setQuery(
            "SELECT id,params FROM #__jsprocket_widgets WHERE layout='features' AND theme='overlap'"
        )->loadAssocList();

        if ($rows === []) {
            return 0;
        }

        $db->transactionStart();

        try {
            foreach ($rows as $row) {
                $params = json_decode($row['params'], true, 512, JSON_THROW_ON_ERROR);

                foreach (array_keys($params) as $key) {
                    if (!str_starts_with($key, 'features_')) {
                        continue;
                    }

                    $new = 'offsetcards_' . substr($key, 9);

                    // Respect settings already saved for the new layout.
                    if (!array_key_exists($new, $params)) {
                        $params[$new] = $params[$key];
                    }

                    unset($params[$key]);
                }

                $value = (object) [
                    'id'     => (int) $row['id'],
                    'layout' => 'offsetcards',
                    'theme'  => 'light',
                    'params' => json_encode($params, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                ];
                $db->updateObject('#__jsprocket_widgets', $value, 'id');
            }

            $db->transactionCommit();
        } catch (\Throwable $error) {
            $db->transactionRollback();
            throw $error;
        }

        return count($rows);
    }
}
