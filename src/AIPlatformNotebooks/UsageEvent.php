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

class UsageEvent extends \Google\Model
{
  protected $agentSessionStartType = AgentSessionStart::class;
  protected $agentSessionStartDataType = '';
  protected $bigqueryFeatureUseType = BigQueryFeatureUse::class;
  protected $bigqueryFeatureUseDataType = '';
  protected $bigqueryJobType = BigQueryJob::class;
  protected $bigqueryJobDataType = '';
  protected $cellExecutionType = CellExecution::class;
  protected $cellExecutionDataType = '';
  protected $editingSessionType = EditingSession::class;
  protected $editingSessionDataType = '';
  /**
   * Required. When the event happened on the instance.
   *
   * @var string
   */
  public $eventTime;
  protected $extensionUsageType = ExtensionUsage::class;
  protected $extensionUsageDataType = '';
  protected $installedPackagesType = InstalledPackages::class;
  protected $installedPackagesDataType = '';
  protected $notebookFileActionType = NotebookFileAction::class;
  protected $notebookFileActionDataType = '';
  protected $notebookInventoryType = NotebookInventory::class;
  protected $notebookInventoryDataType = '';
  protected $resourceUsageType = ResourceUsage::class;
  protected $resourceUsageDataType = '';
  protected $runtimeSessionType = RuntimeSession::class;
  protected $runtimeSessionDataType = '';
  protected $saveAttemptType = SaveAttempt::class;
  protected $saveAttemptDataType = '';

  /**
   * An AI agent session started on the instance.
   *
   * @param AgentSessionStart $agentSessionStart
   */
  public function setAgentSessionStart(AgentSessionStart $agentSessionStart)
  {
    $this->agentSessionStart = $agentSessionStart;
  }
  /**
   * @return AgentSessionStart
   */
  public function getAgentSessionStart()
  {
    return $this->agentSessionStart;
  }
  /**
   * The user used a feature of the BigQuery JupyterLab plugin.
   *
   * @param BigQueryFeatureUse $bigqueryFeatureUse
   */
  public function setBigqueryFeatureUse(BigQueryFeatureUse $bigqueryFeatureUse)
  {
    $this->bigqueryFeatureUse = $bigqueryFeatureUse;
  }
  /**
   * @return BigQueryFeatureUse
   */
  public function getBigqueryFeatureUse()
  {
    return $this->bigqueryFeatureUse;
  }
  /**
   * The BigQuery JupyterLab plugin ran a query.
   *
   * @param BigQueryJob $bigqueryJob
   */
  public function setBigqueryJob(BigQueryJob $bigqueryJob)
  {
    $this->bigqueryJob = $bigqueryJob;
  }
  /**
   * @return BigQueryJob
   */
  public function getBigqueryJob()
  {
    return $this->bigqueryJob;
  }
  /**
   * A notebook cell finished running.
   *
   * @param CellExecution $cellExecution
   */
  public function setCellExecution(CellExecution $cellExecution)
  {
    $this->cellExecution = $cellExecution;
  }
  /**
   * @return CellExecution
   */
  public function getCellExecution()
  {
    return $this->cellExecution;
  }
  /**
   * A notebook was open in JupyterLab.
   *
   * @param EditingSession $editingSession
   */
  public function setEditingSession(EditingSession $editingSession)
  {
    $this->editingSession = $editingSession;
  }
  /**
   * @return EditingSession
   */
  public function getEditingSession()
  {
    return $this->editingSession;
  }
  /**
   * Required. When the event happened on the instance.
   *
   * @param string $eventTime
   */
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  /**
   * @return string
   */
  public function getEventTime()
  {
    return $this->eventTime;
  }
  /**
   * The user used a JupyterLab extension.
   *
   * @param ExtensionUsage $extensionUsage
   */
  public function setExtensionUsage(ExtensionUsage $extensionUsage)
  {
    $this->extensionUsage = $extensionUsage;
  }
  /**
   * @return ExtensionUsage
   */
  public function getExtensionUsage()
  {
    return $this->extensionUsage;
  }
  /**
   * The packages installed in one kernel environment.
   *
   * @param InstalledPackages $installedPackages
   */
  public function setInstalledPackages(InstalledPackages $installedPackages)
  {
    $this->installedPackages = $installedPackages;
  }
  /**
   * @return InstalledPackages
   */
  public function getInstalledPackages()
  {
    return $this->installedPackages;
  }
  /**
   * A file operation on a notebook.
   *
   * @param NotebookFileAction $notebookFileAction
   */
  public function setNotebookFileAction(NotebookFileAction $notebookFileAction)
  {
    $this->notebookFileAction = $notebookFileAction;
  }
  /**
   * @return NotebookFileAction
   */
  public function getNotebookFileAction()
  {
    return $this->notebookFileAction;
  }
  /**
   * Number of notebooks on the instance.
   *
   * @param NotebookInventory $notebookInventory
   */
  public function setNotebookInventory(NotebookInventory $notebookInventory)
  {
    $this->notebookInventory = $notebookInventory;
  }
  /**
   * @return NotebookInventory
   */
  public function getNotebookInventory()
  {
    return $this->notebookInventory;
  }
  /**
   * CPU, GPU and disk use on the instance over a window of time.
   *
   * @param ResourceUsage $resourceUsage
   */
  public function setResourceUsage(ResourceUsage $resourceUsage)
  {
    $this->resourceUsage = $resourceUsage;
  }
  /**
   * @return ResourceUsage
   */
  public function getResourceUsage()
  {
    return $this->resourceUsage;
  }
  /**
   * A Jupyter Server session ended.
   *
   * @param RuntimeSession $runtimeSession
   */
  public function setRuntimeSession(RuntimeSession $runtimeSession)
  {
    $this->runtimeSession = $runtimeSession;
  }
  /**
   * @return RuntimeSession
   */
  public function getRuntimeSession()
  {
    return $this->runtimeSession;
  }
  /**
   * JupyterLab tried to save a notebook.
   *
   * @param SaveAttempt $saveAttempt
   */
  public function setSaveAttempt(SaveAttempt $saveAttempt)
  {
    $this->saveAttempt = $saveAttempt;
  }
  /**
   * @return SaveAttempt
   */
  public function getSaveAttempt()
  {
    return $this->saveAttempt;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(UsageEvent::class, 'Google_Service_AIPlatformNotebooks_UsageEvent');
