<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\AIPlatformNotebooks;

class NotebookFileAction extends \Google\Model
{
  /**
   * Not used.
   */
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  /**
   * The user created a new notebook.
   */
  public const ACTION_CREATE = 'CREATE';
  /**
   * The user uploaded a notebook from their computer.
   */
  public const ACTION_UPLOAD = 'UPLOAD';
  /**
   * The user copied or duplicated a notebook.
   */
  public const ACTION_COPY = 'COPY';
  /**
   * The user renamed or moved a notebook.
   */
  public const ACTION_RENAME = 'RENAME';
  /**
   * JupyterLab saved the notebook, because the user asked or through autosave.
   */
  public const ACTION_SAVE = 'SAVE';
  /**
   * The user deleted a notebook.
   */
  public const ACTION_DELETE = 'DELETE';
  /**
   * The user opened the notebook.
   */
  public const ACTION_OPEN = 'OPEN';
  /**
   * Required. The operation.
   *
   * @var string
   */
  public $action;

  /**
   * Required. The operation.
   *
   * Accepted values: ACTION_UNSPECIFIED, CREATE, UPLOAD, COPY, RENAME, SAVE,
   * DELETE, OPEN
   *
   * @param self::ACTION_* $action
   */
  public function setAction($action)
  {
    $this->action = $action;
  }
  /**
   * @return self::ACTION_*
   */
  public function getAction()
  {
    return $this->action;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(NotebookFileAction::class, 'Google_Service_AIPlatformNotebooks_NotebookFileAction');
