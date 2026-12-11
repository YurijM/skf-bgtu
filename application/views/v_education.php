<style>
	.td-top > tbody > tr > td {
		vertical-align: top;
	}
</style>

<div class="education row">
	<h2 class="text-center"><?= $page_title ?></h2>

	<h5 class="text-center">
		Информация о реализуемых образовательных программах с указанием уровня общего или профессионального
		образования, формы обучения, нормативного срока
		обучения, кода и наименования профессии, специальности, направления подготовки, учебных предметов,
		дисциплин (модулей), практики<br>
		Информация о наличии или об отсутствии государственной аккредитации образовательной деятельности по
		реализуемым образовательным программам
	</h5>
	<div class="text-center" style="margin-bottom: .5em;">
		<?= HTML::anchor(
			$dir_docs . 'reestr_acc.pdf',
			'Выписка из государственной информационной системы «Реестр организаций, осуществляющих образовательную деятельность по имеющим государственную аккредитацию образовательным программам» от 26.01.2026г. (стр. 8-9)',
			[
				'target' => '_blank',
				'style' => 'text-decoration: underline;'
			]
		) ?>
	</div>
	<div class="table table-responsive" itemprop="eduAccred">
		<table class="table-responsive table-condensed table-bordered">
			<tr>
				<th rowspan="2" style="width: 7%">Код специальности, направления подготовки</th>
				<th rowspan="2" style="width: 25%">Наименование профессии, специальности, направления подготовки</th>
				<th rowspan="2" style="width: 18%">Уровень образования</th>
				<th colspan="3" style="width: 30%">Нормативный срок обучения</th>
				<th rowspan="2" style="width: 10%">
					Учебные предметы, дисциплины (модули), практики, предусмотренные соответствующей образовательной
					программой
				</th>
				<th rowspan="2" style="width: 10%">
					Наличие или отсутствие государственной аккредитации (ГА) образовательной деятельности. Срок действия
					ГА
				</th>
			</tr>
			<tr>
				<th>Очная форма обучения</th>
				<th>Очно-заочная форма обучения</th>
				<th>Заочная форма обучения</th>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.03.01</td>
				<td itemprop="eduName">Строительство</td>
				<td class="text-center" itemprop="eduLevel">Высшее образование - бакалавриат</td>
				<td class="text-center" itemprop="learningTerm">4 года</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_08.03.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">09.03.01</td>
				<td itemprop="eduName">Информатика и вычислительная техника</td>
				<td class="text-center" itemprop="eduLevel">Высшее образование - бакалавриат</td>
				<td class="text-center" itemprop="learningTerm">4 года</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_09.03.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td itemprop="eduName">Экономика</td>
				<td class="text-center" itemprop="eduLevel">Высшее образование - бакалавриат</td>
				<td class="text-center" itemprop="learningTerm">4 года</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_38.03.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">38.03.02</td>
				<td itemprop="eduName">Менеджмент</td>
				<td class="text-center" itemprop="eduLevel">Высшее образование - бакалавриат</td>
				<td class="text-center" itemprop="learningTerm">4 года</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center" itemprop="learningTerm">5 лет</td>
				<td class="text-center"></td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.01.27</td>
				<td itemprop="eduName">Мастер общестроительных работ</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 11 классов 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_08.01.27.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.01</td>
				<td itemprop="eduName">Строительство и эксплуатация зданий и сооружений</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 3 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_08.02.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.14</td>
				<td itemprop="eduName">Эксплуатация и обслуживание многоквартирного дома</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 2 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_08.02.14.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">10.02.05</td>
				<td itemprop="eduName">Обеспечение информационной безопасности автоматизированных систем</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 3 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_10.02.05.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">38.02.01</td>
				<td itemprop="eduName">Экономика и бухгалтерский учет (по отраслям)</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 2 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_38.02.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">07.02.01</td>
				<td itemprop="eduName">Архитектура</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 2 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_07.02.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">46.01.03</td>
				<td itemprop="eduName">Делопроизводитель</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 11 классов 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_46.01.03-1.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">54.02.01</td>
				<td itemprop="eduName">Дизайн (по отраслям)</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 3 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predm_54.02.01.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.08</td>
				<td itemprop="eduName">Монтаж и эксплуатация оборудования и систем газоснабжения</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 3 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_08.02.08.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<div class="text-center" style="margin-bottom: .5em;">
						Бессрочно
					</div>
					<?= Html::anchor(
						$dir_docs . 'reestr_acc.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">09.02.12</td>
				<td itemprop="eduName">Техническая эксплуатация и сопровождение информационных систем</td>
				<td class="text-center" itemprop="eduLevel">Среднее профессиональное образование</td>
				<td class="text-center" itemprop="learningTerm">На базе 9 классов 2 года 10 месяцев</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center" itemprop="learningTerm">-</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'predmeti_09.02.12.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPred eduPrac',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
			</tr>
		</table>
	</div>

	<h4 class="text-center">
		Описание образовательных программ с приложением образовательной программы, учебного плана, аннотации к
		рабочим программам дисциплин, практик,
		календарного учебного графика, методических и иных документах (в форме электронных документов)
	</h4>

	<h5 class="text-primary text-center">
		Высшее образование - бакалавриат
	</h5>
	<div class="table table-responsive" itemprop="eduOp">
		<table class="table-responsive table-condensed table-bordered" itemprop=eduLevel>
			<tr>
				<th>Код специальности, направления подготовки</th>
				<th>Наименование профессии, специальности, направления подготовки</th>
				<th>Образовательная программа, направленность, профиль, шифр и наименование научной специальности</th>
				<th>Реализуемые формы обучения</th>
				<th>Учебный план</th>
				<th>Описание образовательной программы</th>
				<th>Рабочие программы</th>
				<th>Календарный учебный график</th>
				<th>Методические и иные документы, разработанные образовательной организацией</th>
				<th>Рабочие программы практик</th>
			</tr>

			<tr>
				<td class="text-center" rowspan="4" itemprop="eduCode">08.03.01</td>
				<td rowspan="4" itemprop="eduName">Строительство</td>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2023)</td>
				<td class="text-center" rowspan="4" itemprop="eduForm">Очная</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.03.01o.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 31.05.2023
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.03.01_o21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_o23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td rowspan=22 class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'graf_vo.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 21.08.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'um_08.03.01_o21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_o23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2024)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_o24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_o24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2025)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_o25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_o25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2026)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_o26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_o26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" rowspan="4" itemprop="eduCode">08.03.01</td>
				<td itemprop="eduName" rowspan="4">Строительство</td>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2023)</td>
				<td class="text-center" rowspan="4" itemprop="eduForm">Очно-заочная</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.03.01oz.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 25.05.2022
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.03.01_oz21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<!--<td class="text-center">
					<? /*= Html::anchor(
						$dir_docs_education . 'hop_08.03.01_oz21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) */ ?>
				</td>-->
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_oz23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'um_08.03.01_oz21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_oz23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2024)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_oz24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_oz24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2025)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_oz25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_oz25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2026)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_oz26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_oz26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" itemprop="eduCode">08.03.01</td>
				<td itemprop="eduName">Строительство</td>
				<td itemprop="eduProf">Промышленное и гражданское строительство (2022)</td>
				<td class="text-center" itemprop="eduForm">Заочная</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.03.01z.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 25.05.2022
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.03.01_z21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.03.01_z22.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'um_08.03.01_z21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.03.01_z22.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" rowspan="4" itemprop="eduCode">09.03.01</td>
				<td itemprop="eduName" rowspan="4">Информатика и вычислительная техника</td>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2023-2024)</td>
				<td class="text-center" rowspan="4" itemprop="eduForm">Очная</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'up_09.03.01_o23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'hop_09.03.01_o23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_o23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 28.08.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'um_09.03.01_o21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_o23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2024-2025)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_o24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_o24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2025-2026)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_o25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_o25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2026-2027)</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_o26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_o26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" rowspan="5" itemprop="eduCode">09.03.01</td>
				<td rowspan="5" itemprop="eduName">Информатика и вычислительная техника</td>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2022-2023)</td>
				<td class="text-center" rowspan="5" itemprop="eduForm">Заочная</td>
				<td class="text-center" rowspan="4">
					<?= Html::anchor(
						$dir_docs_education . 'up_09.03.01_z19-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
				<td class="text-center" rowspan="5">
					<?= Html::anchor(
						$dir_docs_education . 'hop_09.03.01_z19-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]

					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_z22.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.08.2022
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="5">
					<?= Html::anchor(
						$dir_docs_education . 'um_09.03.01_z21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_z22.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2022
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2023-2024)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_z23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_z23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2024-2025)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_z24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_z24.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2025-2026)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_z25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_z25.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td itemprop="eduProf">Вычислительные машины, комплексы, системы и сети (2026-2027)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_09.03.01z26.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.03.01_z26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'practica_09.03.01_z26.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td itemprop="eduName">Экономика</td>
				<td itemprop="eduProf">Экономика предприятий и организаций (2022-2026)</td>
				<td class="text-center" itemprop="eduForm">Очная</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_38.03.01_o21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" itemprop="opMain">
					<?= Html::anchor(
						$dir_docs_education . 'hop_38.03.01_o21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td>
					<?= Html::anchor(
						$dir_docs_education . 'rp_38.03.01_o21-23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'um_38.03.01_o21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_38.03.01_o21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td itemprop="eduName">Экономика</td>
				<td itemprop="eduProf">Экономика предприятий и организаций (2022-2026)</td>
				<td class="text-center" itemprop="eduForm">Заочная</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_38.03.01_z21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2021
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_38.03.01_z21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td rowspan="2">
					<?= Html::anchor(
						$dir_docs_education . 'rp_38.03.01_z21-23.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'um_38.03.01_z21-23.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td rowspan="2" class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_38.03.01_z21-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 09.10.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td itemprop="eduName">Экономика</td>
				<td itemprop="eduProf">Экономика предприятий и организаций (2022-2026)</td>
				<td class="text-center" itemprop="eduForm">Очно-заочная</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_38.03.01_oz21-24.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 26.05.2021
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_38.03.01_oz21-24.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 10.09.2021
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'um_38.03.01_oz21-24.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>

			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td itemprop="eduName">Экономика</td>
				<td itemprop="eduProf">Финансовая разведка (2024)</td>
				<td class="text-center" itemprop="eduForm">Очная</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_38.03.01_fro.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Глаголев Сергей Николаевич
Должность: ректор
Уникальный ключ: 2c649776ce03da0494ed73c86a12c16e'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_38.03.01_fro.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 07.10.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_38.03.01fr.7z',
						'<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'um_38.03.01_fro.pdf',
						'<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'methodology',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_38.03.01_fro.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>
		</table>
	</div>

	<h5 class="text-primary text-center">
		Среднее профессиональное образование
	</h5>

	<div class="table table-responsive" itemprop="eduOp">
		<table class="table-responsive table-condensed table-bordered" itemprop=eduLevel>
			<tr>
				<th style="width: 7%">Код специальности, направления подготовки</th>
				<th style="width: 23%">Наименование профессии, специальности, направления подготовки</th>
				<th style="width: 10%">Учебный план</th>
				<th style="width: 10%">Описание образовательной программы</th>
				<th style="width: 10%" itemprop="educationAnnotation">
					Рабочие программы
				</th>
				<th style="width: 10%">Календарный учебный график</th>
				<th style="width: 10%">Рабочие программы практик</th>
				<th style="width: 10%">Рабочие программы ГИА</th>
			</tr>

			<tr>
				<td rowspan="2" class="text-center" itemprop="eduCode">10.02.05</td>
				<td itemprop="eduName">Обеспечение информационной безопасности автоматизированных систем (2023)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_10.02.05_2023.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_10.02.05_2023.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="2">
					<?= Html::anchor(
						$dir_docs_education . 'rp_10.02.05.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="2">
					<?= Html::anchor(
						$dir_docs_education . 'kg_10.02.05.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="2">
					<?= Html::anchor(
						$dir_docs_education . 'practica_10.02.05.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center" rowspan="2">
					<?= Html::anchor(
						$dir_docs_education . 'gia_10.02.05.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>
			<tr>
				<td itemprop="eduName">Обеспечение информационной безопасности автоматизированных систем (2024-2026)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_10.02.05_2024.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_10.02.05_2024.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.01.27</td>
				<td itemprop="eduName">Мастер общестроительных работ</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.01.27.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.01.27.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'op_08.01.27.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_08.01.27.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.01.27.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.14</td>
				<td itemprop="eduName">Эксплуатация и обслуживание многоквартирного дома</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.02.14.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.02.14.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'op_08.02.14.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'graf_08.02.14.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 30.05.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.02.14.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">38.02.01</td>
				<td itemprop="eduName">Экономика и бухгалтерский учет (по отраслям) (2025)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_38.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_38.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_38.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_38.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_38.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_38.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">07.02.01</td>
				<td itemprop="eduName">Архитектура (2022, 2023)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_07.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'

							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'style' => 'margin-bottom: .25em',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
					<br>
					<?= Html::anchor(
						$dir_docs_education . 'up_07.02.01_2024.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 30.05.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_07.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'op_07.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_07.02.01_22-23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_07.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_07.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 19.05.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">07.02.01</td>
				<td itemprop="eduName">Архитектура (2024-2026)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_07.02.01_24-25.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 17.07.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'

							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'style' => 'margin-bottom: .25em',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_07.02.01_26.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 17.07.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'

							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'style' => 'margin-bottom: .25em',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_07.02.01_24-26.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">46.01.03</td>
				<td itemprop="eduName">Делопроизводитель</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_46.01.03.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 30.05.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_46.01.03.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.03.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_46.01.03.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.02.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>

				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_46.01.03.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_46.01.03.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 02.02.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_46.01.03.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.02.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.01</td>
				<td itemprop="eduName">Строительство и эксплуатация зданий и сооружений (2023)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 30.05.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.02.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td></td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_08.02.01_23.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_08.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.02.2023
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.01</td>
				<td itemprop="eduName">Строительство и эксплуатация зданий и сооружений (2025, 2026)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.02.01_25.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 17.07.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'

							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'style' => 'margin-bottom: .25em',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.02.01_2026.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 29.01.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'

							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'style' => 'margin-bottom: .25em',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_08.02.01_25-26.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 22.05.2026
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center"></td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">54.02.01</td>
				<td itemprop="eduName">Дизайн (по отраслям)</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_54.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_54.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_54.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kg_54.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationShedule',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'practica_54.02.01.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'eduPr'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_54.02.01.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 01.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.02.08</td>
				<td itemprop="eduName">Монтаж и эксплуатация оборудования и систем газоснабжения</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_08.02.08.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_08.02.08.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_08.02.08.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kug_08.02.08.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'pp_08.02.08.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						['class' => 'btn btn-sm btn-info']
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_08.02.08.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 23.04.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">09.02.12</td>
				<td itemprop="eduName">Техническая эксплуатация и сопровождение информационных систем
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'up_09.02.12.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 20.01.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationPlan',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'hop_09.02.12.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 29.08.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'opMain',
							'target' => '_blank'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'rp_09.02.12.7z',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 29.08.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> 7z',
						[
							'class' => 'btn btn-sm btn-info',
							'itemprop' => 'educationRpd'
						]
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'kug_09.02.12.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 20.11.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'pp_09.02.12.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 15.05.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
				<td class="text-center">
					<?= Html::anchor(
						$dir_docs_education . 'gia_09.02.12.pdf',
						HTML::image(
							$dir_img . 'signature.png',
							[
								'style' => 'max-width: 1.5em; margin-right: .5em',
								'title' => 'Файл подписан простой электронной подписью
Дата: 29.08.2025
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
							]
						) . '<i class="far fa-file-pdf"></i> pdf',
						['class' => 'btn btn-sm btn-info', 'target' => '_blank']
					) ?>
				</td>
			</tr>
		</table>
	</div>

	<h5 class="text-center">
		Информация по адаптированным образовательным программам
	</h5>

	<p style="margin-bottom: 1.5em">
		Адаптированные образовательные программы на данный момент не реализуются.
	</p>


	<h5 class="text-center" itemprop="internationalDog">
		Заключенные и планируемые к заключению договоры с иностранными и (или) международными организациями по
		вопросам образования и науки
	</h5>
	<p style="margin-bottom: 1.5em">
		На данный момент не заключались договоры с иностранными и (или) международными организациями по вопросам
		образования и науки.
	</p>

	<h5 class="text-center" style="margin-bottom: 1em">
		<?= HTML::image(
			$dir_img . 'signature.png',
			[
				'style' => 'max-width: 1em',
				'title' => 'Файл подписан простой электронной подписью
Дата: 14.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
			]
		) ?>
		<?= HTML::anchor($dir_docs . 'chisl.pdf',
			'Информация о численности обучающихся за счет бюджетных ассигнований федерального бюджета, бюджетов субъектов Российской Федерации, местных бюджетов, по договорам об образовании за счет средств физических и (или) юридических лиц',
			[
				'style' => 'text-decoration: underline !important; color: #333 !important',
				'itemprop' => "eduChislenEl",
				'target' => '_blank'
			]
		) ?>
	</h5>

	<h5 class="text-center" style="margin-bottom: 1em">
		<?= HTML::image(
			$dir_img . 'signature.png',
			[
				'style' => 'max-width: 1em',
				'title' => 'Файл подписан простой электронной подписью
Дата: 30.05.2024
ФИО: Курбатов Владимир Леонидович
Должность: первый заместитель директора
Уникальный ключ: 5f9e5d79cd1555bedbf271ba7dddc82b7348723b'
			]
		) ?>
		<?= HTML::anchor($dir_docs . 'inf_language.pdf',
			'Информация о языках образования',
			[
				'style' => 'text-decoration: underline !important; color: #333 !important',
				'itemprop' => "languageEl",
				'target' => '_blank'
			]
		) ?>
	</h5>

	<h5 class="text-center" style="margin-bottom: 1em">
		<?= HTML::image(
			$dir_img . 'signature.png',
			[
				'style' => 'max-width: 1em',
				'title' => 'Файл подписан простой электронной подписью
Дата: 14.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
			]
		) ?>
		<?= HTML::anchor($dir_docs . 'priem.pdf',
			'Информация о результатах приема по каждой профессии, специальности среднего профессионального образования (при наличии вступительных испытаний), каждому направлению подготовки или специальности высшего образования с различными условиями приема (на места, финансируемые за счет бюджетных ассигнований федерального бюджета, бюджетов субъектов Российской Федерации, местных бюджетов, по договорам об образовании за счет средств физических и (или) юридических лиц)',
			[
				'style' => 'text-decoration: underline !important; color: #333 !important',
				'itemprop' => 'eduPriemEl',
				'target' => '_blank'
			]
		) ?>
	</h5>

	<h5 class="text-center" style="margin-bottom: 1em">
		<?= HTML::image(
			$dir_img . 'signature.png',
			[
				'style' => 'max-width: 1em',
				'title' => 'Файл подписан простой электронной подписью
Дата: 14.09.2026
ФИО: Шумилова Евгения Юрьевна
Должность: и.о. директора
Уникальный ключ: 78967bf71b0ee9735522b9b9d5c6d63f10101171'
			]
		) ?>
		<?= HTML::anchor($dir_docs . 'perevod_vost_otch.pdf',
			'Информация о результатах перевода, восстановления и отчисления',
			[
				'style' => 'text-decoration: underline !important; color: #333 !important',
				'itemprop' => 'eduPerevodEl',
				'target' => '_blank'
			]
		) ?>
	</h5>

	<h5 class="text-center">
		Информация о направлениях и результатах научной (научно-исследовательской) деятельности и
		научно-исследовательской базе для ее осуществления
	</h5>
	<div class="table table-responsive" itemprop="eduNir">
		<table class="td-top table-responsive table-condensed table-bordered">
			<tr>
				<th>№ п\п</th>
				<th>Код специальности, направления подготовки</th>
				<th>Наименование профессии, специальности, направления подготовки</th>
				<th>
					Перечень научных направлений, в рамках которых ведется научная (научно-исследовательская)
					деятельность
				</th>
				<th>
					Сведения о научно-исследовательской базе для осуществления научной (научно-исследовательской)
					деятельности
				</th>
				<th>
					Результаты научной (научно-исследовательской) деятельности
				</th>
			</tr>
			<tr>
				<td>1</td>
				<td class="text-center" itemprop="eduCode">08.03.01</td>
				<td class="text-center" itemprop="eduName">Строительство</td>
				<td itemprop="perechenNir">
					Исследование и разработка объемно-планировочных и конструктивных решений зданий различного
					назначения трансформируемых в период строительства
					и эксплуатации.<br>
					Ресуросбережение и энергоэффективность в строительстве и жилищно-коммунальном хозяйстве.
				</td>
				<td itemprop="baseNir">
					Библиотечно-информационный центр (библиотека).<br>
					Испытательная лаборатория строительных материалов.<br>
					Специализированная установка для лабораторных работ по гидравлике.<br>
					Аудитории коллективного пользования информационного и коммуникационного оборудования (компьютерные
					классы).<br>
					Аудитории с видеопроекторами/мультимедийным оборудованием.<br>
					Лекционный интерактивный зал, приспособленный для проведения международных научных конференций,
					семинаров, заседаний.
				</td>
				<td rowspan="3" itemprop="resultNir">
					Количество НПР, принимающих участие в научной (научно-исследовательской) деятельности: 20 чел.<br>
					Количество изданных монографий научно-педагогического персонала образовательного учреждения по всем
					научным направлениям за последний год: 1
					шт.<br>
					Количество изданных и принятых к публикации статей в изданиях, рекомендованных ВАК для публикации
					научных работ за последний год: 6 шт.<br>
					Количество изданных и принятых к публикации статей в изданиях, индексируемых в базах Web of Science
					и Scopus за последний год: 2 шт.<br>
					Количество изданных и принятых к публикации статей в изданиях, включенных в Российский индекс
					научного цитирования (РИНЦ) за последний год: 69
					шт.
				</td>
			</tr>
			<tr>
				<td>2</td>
				<td class="text-center" itemprop="eduCode">09.03.01</td>
				<td class="text-center" itemprop="eduName">Информатика и вычислительная техника</td>
				<td itemprop="perechenNir">
					Разработка программного обеспечения интеллектуальных систем в технике, технологиях и информационной
					безопасности
				</td>
				<td itemprop="baseNir">
					Библиотечно-информационный центр (библиотека).<br>
					Аудитории коллективного пользования информационного и коммуникационного оборудования (компьютерные
					классы).<br>
					Аудитории с видеопроекторами/мультимедийным оборудованием.<br>
					Лекционный интерактивный зал, приспособленный для проведения международных научных конференций,
					семинаров, заседаний.
				</td>
			</tr>
			<tr>
				<td>3</td>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td class="text-center" itemprop="eduName">Экономика</td>
				<td itemprop="perechenNir">
					Развитие учетно-контрольной и аналитической подсистем предприятий реального сектора экономики РФ в
					целях обеспечения их устойчивого
					функционирования.<br>
					Проблемы развития региона.<br>
					Актуальные проблемы и направления развития российской экономики и финансов.
				</td>
				<td itemprop="baseNir">
					Библиотечно-информационный центр (библиотека).<br>
					Аудитории коллективного пользования информационного и коммуникационного оборудования (компьютерные
					классы).<br>
					Аудитории с видеопроекторами/мультимедийным оборудованием.<br>
					Лекционный интерактивный зал, приспособленный для проведения международных научных конференций,
					семинаров, заседаний.
				</td>
			</tr>
		</table>
	</div>

	<h5 class="text-center">
		Сведения о наличии специальных технических средств обучения коллективного и индивидуального пользования
		для инвалидов и лиц с ограниченными
		возможностями здоровья.
	</h5>

	<div style="margin-bottom: 1em">
		Специальные технические средства обучения коллективного и индивидуального пользования для инвалидов и лиц
		с ограниченными возможностями здоровья на
		данный момент не имеются.
	</div>

	<h5 class="text-center">
		Информация о трудоустройстве выпускников в виде численности трудоустроенных выпускников прошлого учебного
		года, освоивших основные профессиональные
		образовательные программы среднего профессионального и высшего образования
	</h5>

	<div class="table table-responsive" itemprop="graduateJob">
		<table class="table-responsive table-bordered table-condensed">
			<tr>
				<th>
					Код специальности/ направления подготовки
				</th>
				<th>
					Наименование профессии, специальности, направления подготовки, наименование группы научных
					специальностей
				</th>
				<th>
					Образовательная программа, направленность, профиль, шифр и наименование научной специальности
				</th>
				<th>
					Количество выпускников
				</th>
				<th>
					Количество трудоустроенных выпускников
				</th>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.01.07</td>
				<td class="text-center" itemprop="eduName">Мастер общестроительных работ</td>
				<td class="text-center" itemprop="eduProf">Мастер общестроительных работ</td>
				<td class="text-center" itemprop="v1">5</td>
				<td class="text-center" itemprop="t1">3</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">10.02.05</td>
				<td class="text-center" itemprop="eduName">Обеспечение информационной безопасности автоматизированных систем</td>
				<td class="text-center" itemprop="eduProf">Обеспечение информационной безопасности автоматизированных систем</td>
				<td class="text-center" itemprop="v1">49</td>
				<td class="text-center" itemprop="t1">18</td>
			</tr>
			<!--<tr>
				<td class="text-center">08.02.11</td>
				<td class="text-center">Управление, эксплуатация и обслуживание многоквартирного дома</td>
				<td class="text-center">Управление, эксплуатация и обслуживание многоквартирного дома</td>
				<td class="text-center">8</td>
				<td class="text-center">5</td>
			</tr>
			<tr>
				<td class="text-center">38.02.01</td>
				<td class="text-center">Экономика и бухгалтерский учет (по отраслям)</td>
				<td class="text-center">Экономика и бухгалтерский учет (по отраслям)</td>
				<td class="text-center">7</td>
				<td class="text-center">6</td>
			</tr>-->
			<tr>
				<td class="text-center" itemprop="eduCode">46.01.03</td>
				<td class="text-center" itemprop="eduName">Делопроизводитель</td>
				<td class="text-center" itemprop="eduProf">Делопроизводитель</td>
				<td class="text-center" itemprop="v1">3</td>
				<td class="text-center" itemprop="t1">3</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">07.02.0</td>
				<td class="text-center" itemprop="eduName">Архитектура</td>
				<td class="text-center" itemprop="eduProf">Архитектура</td>
				<td class="text-center" itemprop="v1">16</td>
				<td class="text-center" itemprop="t1">4</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">08.03.01</td>
				<td class="text-center" itemprop="eduName">Строительство</td>
				<td class="text-center" itemprop="eduProf">Промышленное и гражданское строительство</td>
				<td class="text-center" itemprop="v1">47</td>
				<td class="text-center" itemprop="t1">33</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">38.03.01</td>
				<td class="text-center" itemprop="eduName">Экономика</td>
				<td class="text-center" itemprop="eduProf">Экономика предприятий и организаций</td>
				<td class="text-center" itemprop="v1">6</td>
				<td class="text-center" itemprop="t1">5</td>
			</tr>
			<tr>
				<td class="text-center" itemprop="eduCode">09.03.01</td>
				<td class="text-center" itemprop="eduName">Информатика и вычислительная техника</td>
				<td class="text-center" itemprop="eduProf">Вычислительные машины, комплексы, системы и сети</td>
				<td class="text-center" itemprop="v1">13</td>
				<td class="text-center" itemprop="t1">9</td>
			</tr>
		</table>
	</div>

	<div class="col-xs-12" style="margin-bottom: 1em">
		<?= HTML::anchor(
			$dir_docs_education . 'sogl_cz_minv.pdf',
			"Соглашение о взаимодействии c Территориальным центром занятости населения первого уровня Александровского, Андроповского, Минераловодского и Новоселецкого муниципальных округов",
			[
				'target' => '_blank',
				'style' => 'color: #333; text-decoration: underline;'
			]
		) ?>
	</div>

	<div class="col-xs-12" style="margin-bottom: 1em">
		<?= HTML::anchor(
			$dir_docs_education . 'sogl_cz_stav.pdf',
			"Соглашение о взаимодействии с Государственным казенным учреждением службы занятости населения Ставропольского края 'Краевой кадровый центр' г.Ставрополь",
			[
				'target' => '_blank',
				'style' => 'color: #333; text-decoration: underline;'
			]
		) ?>
	</div>

	<div class="col-xs-12" style="margin-bottom: 1em">
		<?= HTML::anchor(
			$dir_docs_education . 'pol_ck.pdf',
			"Положение о центре карьеры",
			[
				'target' => '_blank',
				'style' => 'color: #333; text-decoration: underline;'
			]
		) ?>
	</div>

	<div class="col-xs-12" style="margin-bottom: 1em">
		<?= HTML::anchor(
			$dir_docs_education . 'program.pdf',
			"Программа реализации мероприятий по профориентации и маршрутизации молодежи на 2026-2027 уч. год",
			[
				'target' => '_blank',
				'style' => 'color: #333; text-decoration: underline;'
			]
		) ?>
	</div>
</div>

<script>
	$(document).ready(function () {
		/*$('table:even').addClass('bg-success').addClass('text-success');
		$('table:odd').addClass('bg-info').addClass('text-info');*/
		$('table').addClass('bg-info').addClass('text-info');
	});
</script>