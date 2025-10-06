<style>
    .garage-edit-head {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .garage-edit-mark {
        font-weight: 700;
        font-size: 25px;
        margin: 0;
    }

    .garage-edit-info,
    .garage-edit-vin {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .garage-edit-vin span {
        font-weight: 700;
    }

    .garage-edit-head {
        margin-bottom: 30px;
    }

    .garage-edit-footer {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;

        @media (min-width: 1687px) {
            flex-direction: row;
        }
    }

    .garage-edit-photo-wrapper {
        padding: 20px;
        border-radius: 8px;
        background-color: #f4f4f4;
        
        flex-grow: 2;
        width: 100%;

        @media (min-width: 1687px) {
            max-width: 700px;
        }
    }

    .garage-edit-photo {
        display: grid;
        grid-template-columns: repeat(auto-fit, 140px);
        gap: 20px;
        padding-bottom: 20px;

        @media (min-width: 740px) {
            grid-template-columns: repeat(auto-fit, 150px);
        }
    }

    .garage-edit-photo .garage-edit-input {
        cursor: pointer;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        border: 1px dashed #989aab;
        background-color: transparent;
        background-image: url('assets/images/profile/add-image-bg.svg');
        background-repeat: no-repeat;
        background-position: center;
        margin: 0;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .garage-edit-input input {
        display: none;
    }

    .garage-edit-photo-item {
        position: relative;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .garage-edit-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .garage-edit-photo-delete {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: rgba(30, 30, 30, 0.6);
    }

    .garage-edit-photo-delete span {
        position: absolute;
        bottom: 8px;
        right: 8px;
        border-radius: 8px;
        width: 76px;
        height: 19px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        background-color: #fff;
        font-weight: 400;
        font-size: 12px;
        line-height: 100%;
    }

    .garage-edit-photo-item:hover > .garage-edit-photo-delete {
        display: block;
    }

    .garage-edit-photo-text {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .garage-edit-desc {
        width: 100%;
        flex-grow: 1;

        display: flex;
        flex-direction: column;

        @media (min-width: 1687px) {
            width: auto;
            max-width: 590px;
        }
    }

    .garage-edit-desc label {
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;

        min-height: 200px;

        border: 1px solid #989aab;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .garage-edit-desc span,
    .garage-edit-desc textarea {
        font-weight: 400;
        font-size: 20px;
        color: #000;
    }

    .garage-edit-desc span {
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .garage-edit-desc span:after {
        content: '';
        width: 100px;
        height: 1px;
        background-color: #989aab;

        position: absolute;
        bottom: 0;
        left: 0;
    }

    .garage-edit-desc textarea {
        width: 100%;
        
        max-height: 160px;
        min-height: 160px;

        border: none;
        resize: none;

        @media (min-width: 1687px) {
            max-width: 555px;
        }
    }

    .garage-edit-desc .button {
        width: 260px;
        align-self: flex-end;
        margin-top: auto;
    }
</style>
<div>
    <div class="garage-edit-head">
        <img src="https://avatars.mds.yandex.net/i?id=522e308c08d2529d610118e8a1baa135_l-5350544-images-thumbs&n=13" width="225" alt="" />
        <div>
            <h3 class="garage-edit-mark">HAVAL JOLION 1.5T 4WD</h3>
            <p class="garage-edit-info">1 499 см.куб. бензин, 150 л.с. GW4B15D, 2024</p>
            <p class="garage-edit-vin">VIN-номер: <span>1HGCM82633A123456</span></p>
        </div>
    </div>
    <div class="garage-edit-footer">
        <div class="garage-edit-photo-wrapper">
            <div class="garage-edit-photo">
                <label class="garage-edit-input" title="Добавить фото">
                    <input type="file" id="add-photo" name="photo[]" multiple accept="image/*" />
                </label>
                
                <div class="garage-edit-photo-item">
                    <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" width="150" height="150" alt="">
                    <div class="garage-edit-photo-delete">
                        <span>
                            Удалить 
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="garage-edit-photo-item">
                    <img src="https://avatars.mds.yandex.net/i?id=c64896fab0969b03f733b2d74ca1bc2c3eaf2f97-5086868-images-thumbs&n=13" width="150" height="150" alt="">
                    <div class="garage-edit-photo-delete">
                        <span>
                            Удалить 
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="garage-edit-photo-item">
                    <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" width="150" height="150" alt="">
                    <div class="garage-edit-photo-delete">
                        <span>
                            Удалить 
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="garage-edit-photo-item">
                    <img src="https://avatars.mds.yandex.net/i?id=c64896fab0969b03f733b2d74ca1bc2c3eaf2f97-5086868-images-thumbs&n=13" width="150" height="150" alt="">
                    <div class="garage-edit-photo-delete">
                        <span>
                            Удалить 
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="garage-edit-photo-item">
                    <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" width="150" height="150" alt="">
                    <div class="garage-edit-photo-delete">
                        <span>
                            Удалить 
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
            <div class="garage-edit-photo-text">
                Добавьте до 10 изображений автомобиля, если таковые имеются.
            </div>
        </div>
        <form class="garage-edit-desc">
            <label>
                <span>Описание:</span>
                <textarea id="" placeholder="Введите описание">Семейный автомобиль, используется чаще на выходных.</textarea>
            </label>
            <button class="button button--blue" type="submit">Сохранить</button>
        </form>
    </div>
</div>
