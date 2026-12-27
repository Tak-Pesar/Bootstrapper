[Overview](../../README.md) / [Layers](../../layers.md) / Layer 66

# Layer 66

Compared with layer 65

* Date : 2017-04-21
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9eea4fcf0318a56310d66731367d233ebbe2c621/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 65](../../layer/65/README.md)
* Next : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/66/](https://tl.liveproto.dev/layer/66/)

## Methods `+3`

### Added 3

```diff
+ help.getCdnConfig#52029342 = CdnConfig;
+ upload.getCdnFile#2000bcc3 file_token:bytes offset:int limit:int = upload.CdnFile;
+ upload.reuploadCdnFile#2e7a2020 file_token:bytes request_token:bytes = Bool;
```

[`help.getCdnConfig`](../../method/help.getCdnConfig/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md)

## Constructors `+10 ~3`

### Added 10

```diff
+ cdnConfig#5725e40a public_keys:Vector<CdnPublicKey> = CdnConfig;
+ cdnPublicKey#c982eaba dc_id:int public_key:string = CdnPublicKey;
+ inputMessagesFilterRoundVideo#b549da53 = MessagesFilter;
+ inputMessagesFilterRoundVoice#7a7c17a4 = MessagesFilter;
+ pageBlockChannel#ef1751b5 channel:Chat = PageBlock;
+ sendMessageRecordRoundAction#88f27fbc = SendMessageAction;
+ sendMessageUploadRoundAction#243e1c66 progress:int = SendMessageAction;
+ upload.cdnFile#a99fca4f bytes:bytes = upload.CdnFile;
+ upload.cdnFileReuploadNeeded#eea8e46e request_token:bytes = upload.CdnFile;
+ upload.fileCdnRedirect#1508485a dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes = upload.File;
```

[`cdnConfig`](../../constructor/cdnConfig/README.md) , [`cdnPublicKey`](../../constructor/cdnPublicKey/README.md) , [`inputMessagesFilterRoundVideo`](../../constructor/inputMessagesFilterRoundVideo/README.md) , [`inputMessagesFilterRoundVoice`](../../constructor/inputMessagesFilterRoundVoice/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) , [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) , [`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) , [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

### Changed 3

```diff
- dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true id:int ip_address:string port:int = DcOption;
+ dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true id:int ip_address:string port:int = DcOption;
- documentAttributeVideo#5910cccb duration:int w:int h:int = DocumentAttribute;
+ documentAttributeVideo#ef02ce6 flags:# round_message:flags.0?true duration:int w:int h:int = DocumentAttribute;
- user#d10d979a flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string = User;
+ user#2e13f4c3 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
```

[`dcOption`](../../constructor/dcOption/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`user`](../../constructor/user/README.md)

## Types `+3`

### Added 3

[`CdnConfig`](../../type/CdnConfig/README.md) , [`CdnPublicKey`](../../type/CdnPublicKey/README.md) , [`upload.CdnFile`](../../type/upload.CdnFile/README.md)
