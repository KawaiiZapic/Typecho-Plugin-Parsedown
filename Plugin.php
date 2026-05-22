<?php
/**
 * 使用Parsedown替换Typecho默认的Hyperdown解析器
 *
 * @package Parsedown
 * @author KawaiiZapic
 * @version 0.1.0
 * @link https://i.zapic.moe
 */

namespace TypechoPlugin\Parsedown;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

use Typecho\Widget\Helper\Form\Element\Radio;
use Utils\Helper;
use \Typecho\Plugin\PluginInterface;
use \Typecho\Widget\Helper\Form;
use \Widget\Base\Comments;
use \Widget\Base\Contents;
use \Typecho\Plugin as TypechoPlugin;


class Plugin implements PluginInterface {
    public static function activate() {
        TypechoPlugin::factory(Contents::class)->markdown = __CLASS__ . "::markdown";
        TypechoPlugin::factory(Comments::class)->markdown = __CLASS__ . "::markdown";
    }

    public static function deactivate() { }

    public static function config(Form $form) {
        $form->addInput(
            new Radio("breaks", [true=>"启用", false => "禁用"], true, "松散换行", "在遇到换行时直接转换为换行，不需要行尾空格或者转义")
        );

        $form->addInput(
            new Radio("markupEscaped", [true => "启用", false => "禁用"], false, "HTML 转义", "将 Markdown 中的原始 HTML 作为普通文本转义，而不是作为 HTML 输出")
        );

        $form->addInput(
            new Radio("urlsLinked", [true => "启用", false => "禁用"], true, "自动链接", "自动将裸露的 URL 转换为链接")
        );

        $form->addInput(
            new Radio("safeMode", [true => "启用", false => "禁用"], false, "安全模式", "过滤危险 HTML、事件属性和不安全链接")
        );

        $form->addInput(
            new Radio("strictMode", [true => "启用", false => "禁用"], false, "严格模式", "使用更严格的 Markdown 解析规则，例如标题标记后必须有空格")
        );
    }

    public static function personalConfig(Form $form) { }

    public static function markdown(string $text) {
        require_once dirname(__FILE__) . '/Parsedown.php';
        $options = Helper::options()->plugin("Parsedown");
        return \Parsedown::instance()
            ->setBreaksEnabled($options->breaks)
            ->setMarkupEscaped($options->markupEscaped)
            ->setUrlsLinked($options->urlsLinked)
            ->setSafeMode($options->safeMode)
            ->setStrictMode($options->strictMode)
            ->text($text);
    }
}