<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tools;

final readonly class Origin {
	public const string COMMENT = '~^//\s*LAYER\s+(\d+)\s*$~m';

	public function __construct(public string $repository,public string $branch,public bool $primary,public array $sets,public array $rules){
	}
	static public function all() : array {
		return array(
			'telegramdesktop/tdesktop'=>new self('telegramdesktop/tdesktop','dev',true,array(
				array('api.tl'=>'Telegram/SourceFiles/mtproto/scheme/api.tl','mtproto.tl'=>'Telegram/SourceFiles/mtproto/scheme/mtproto.tl'),
				array('api.tl'=>'Telegram/Resources/tl/api.tl','mtproto.tl'=>'Telegram/Resources/tl/mtproto.tl'),
				array('scheme.tl'=>'Telegram/Resources/scheme.tl'),
				array('scheme.tl'=>'Telegram/SourceFiles/mtproto/scheme.tl')
			),array(
				array(null,self::COMMENT),
				array('Telegram/SourceFiles/mtproto/scheme/layer.tl',self::COMMENT),
				array('Telegram/SourceFiles/mtproto/core_types.h','~\bmtpCurrentLayer\s*=\s*(\d+)~'),
				array('Telegram/SourceFiles/mtproto/mtpCoreTypes.h','~\bmtpCurrentLayer\s*=\s*(\d+)~'),
				array('Telegram/SourceFiles/mtproto/mtpCoreTypes.h','~\bmtpc_invokeWithLayer(\d+)\s*=~')
			)),
			'tdlib/td'=>new self('tdlib/td','master',false,array(
				array('telegram_api.tl'=>'td/generate/scheme/telegram_api.tl','mtproto_api.tl'=>'td/generate/scheme/mtproto_api.tl')
			),array(
				array('td/telegram/Version.h','~\bMTPROTO_LAYER\s*=\s*(\d+)~'),
				array('td/telegram/net/MtprotoHeader.cpp','~\bLAYER\s*=\s*(\d+)~')
			))
		);
	}
	public function url() : string {
		return 'https://github.com/'.$this->repository.'.git';
	}
	public function raw(string $commit,string $path) : string {
		return 'https://raw.githubusercontent.com/'.$this->repository.chr(47).$commit.chr(47).$path;
	}
	public function paths() : array {
		return array_values(array_unique(array_merge(array_merge(...array_map(array_values(...),$this->sets)),array_filter(array_column($this->rules,0)))));
	}
}

?>