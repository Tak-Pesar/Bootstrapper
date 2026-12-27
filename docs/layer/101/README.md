[Overview](../../README.md) / [Layers](../../layers.md) / Layer 101

# Layer 101

Compared with layer 100

* Date : 2019-09-19
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/87d875ca81078313888dbe2854bfb486e0d0301e/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 100](../../layer/100/README.md)
* Next : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/101/](https://tl.liveproto.dev/layer/101/)

## Methods `+3 -3`

### Added 3

```diff
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ wallet.getKeySecretSalt#b57f346 revoke:Bool = wallet.KeySecretSalt;
+ wallet.sendLiteRequest#e2c9d33e body:bytes = wallet.LiteResponse;
```

### Removed 3

```diff
- channels.getBroadcastsForDiscussion#1a87f304 = messages.Chats;
- contest.saveDeveloperInfo#9a5f6e95 vk_id:int name:string phone_number:string age:int city:string = Bool;
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`req_pq`](../../method/req_pq/README.md)

## Constructors `+7 ~3 -5`

### Added 7

```diff
+ bind_auth_key_inner#75a3f765 nonce:long temp_auth_key_id:long perm_auth_key_id:long temp_session_id:long expires_at:int
= BindAuthKeyInner;
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ messageEntityBlockquote#20df5d0 offset:int length:int = MessageEntity;
+ messageEntityStrike#bf0693d4 offset:int length:int = MessageEntity;
+ messageEntityUnderline#9c4e7e8b offset:int length:int = MessageEntity;
+ wallet.liteResponse#764386d7 response:bytes = wallet.LiteResponse;
+ wallet.secretSalt#dd484d64 salt:bytes = wallet.KeySecretSalt;
```

[`bind_auth_key_inner`](../../constructor/bind_auth_key_inner/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md)

### Changed 3

```diff
- help.appUpdate#1da7158f flags:# popup:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
+ help.appUpdate#1da7158f flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
- message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
+ message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
- stickerSet#eeb46f27 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumb:flags.4?PhotoSize thumb_dc_id:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#eeb46f27 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumb:flags.4?PhotoSize thumb_dc_id:flags.4?int count:int hash:int = StickerSet;
```

[`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`message`](../../constructor/message/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

### Removed 5

```diff
- auth.checkedPhone#811ea28e phone_registered:Bool = auth.CheckedPhone;
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- null#56730bcc = Null;
- p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
- p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
```

[`http_wait`](../../constructor/http_wait/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md)

## Types `+4 -3`

### Added 4

`GzipPacked` , `wallet.KeySecretSalt` , `wallet.LiteResponse`

[`BindAuthKeyInner`](../../type/BindAuthKeyInner/README.md)

### Removed 3

`auth.CheckedPhone`

[`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
