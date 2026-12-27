[Overview](../../README.md) / [Layers](../../layers.md) / Layer 11

# Layer 11

Compared with layer 10

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/11.json)
* Files : `11.json`
* Previous : [Layer 10](../../layer/10/README.md)
* Next : [Layer 12](../../layer/12/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/11/](https://tl.liveproto.dev/layer/11/)

## Methods `+1 -1`

### Added 1

```diff
+ invokeWithLayer11#a6b88fdf {X:Type} query:!X = X;
```

### Removed 1

```diff
- invokeWithLayer10#39620c41 {X:Type} query:!X = X;
```

## Constructors `~2`

### Changed 2

```diff
- encryptedChat#6601d14f id:int access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes nonce:bytes key_fingerprint:long = EncryptedChat;
+ encryptedChat#fa56ce36 id:int access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long = EncryptedChat;
- encryptedChatRequested#fda9a7b7 id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes nonce:bytes = EncryptedChat;
+ encryptedChatRequested#c878527e id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes = EncryptedChat;
```

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md)
