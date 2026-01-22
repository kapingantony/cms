<?php
class ContentController {
    public static function aiAssist() {
        Middleware::permission('ai.use');
        $suggestion = AIService::suggestContent("CMS");
        Helper::view('admin/ai-assistant', compact('suggestion'));
    }
}
