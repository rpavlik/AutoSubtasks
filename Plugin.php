<?php

namespace Kanboard\Plugin\AutoSubtasks;

use Kanboard\Core\Plugin\Base;
use Kanboard\Plugin\AutoSubtasks\Action\AutoCreateSubtask;
use Kanboard\Plugin\AutoSubtasks\Action\AutoCreateSubtaskVanilla;
use Kanboard\Plugin\AutoSubtasks\Action\CategoryAutoSubtask;
use Kanboard\Plugin\AutoSubtasks\Action\CategoryAutoSubtaskVanilla;
use Kanboard\Plugin\AutoSubtasks\Action\CategoryColAutoSubtaskVanilla;
use Kanboard\Plugin\AutoSubtasks\Action\SwimlaneAutoCreateSubtaskVanilla;

class Plugin extends Base

{
  public function initialize()

  {
    $this->template->setTemplateOverride('action_creation/params', 'autoSubtasks:action_creation/params');

    if (file_exists('plugins/Subtaskdate')) {
      $this->actionManager->register(new AutoCreateSubtask($this->container));
      $this->actionManager->register(new CategoryAutoSubtask($this->container));
    } else {
      $this->actionManager->register(new AutoCreateSubtaskVanilla($this->container));
      $this->actionManager->register(new CategoryAutoSubtaskVanilla($this->container));
      $this->actionManager->register(new CategoryColAutoSubtaskVanilla($this->container));
      $this->actionManager->register(new SwimlaneAutoCreateSubtaskVanilla($this->container));
    }
  }

  public function getPluginName()
  {
    return 'AutoSubtasks';
  }

  public function getPluginAuthor()
  {
    return 'Craig Crosby, Rylie Pavlik';
  }

  public function getPluginVersion()
  {
    return '2.2.0~rylie1';
  }
  
  public function getPluginDescription()
  {
    return 'Adding automatic actions for subtasks (fork)';
  }

  public function getPluginHomepage()
  {
    return 'https://github.com/rpavlik/AutoSubtasks';
  }
  
  public function getCompatibleVersion()
  {
    return '>=1.0.48';
  }
}
